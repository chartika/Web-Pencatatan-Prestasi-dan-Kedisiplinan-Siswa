<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\User;
use App\Support\Audit;
use App\Exports\StudentsExport;
use App\Imports\StudentsImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    private function visibleStudents(Request $request)
    {
        $user = $request->user();
        $query = Student::with('schoolClass.academicYear')->orderBy('name');

        if ($user->role === User::ROLE_STUDENT_PARENT) {
            $query->whereKey($user->student_id);
        } elseif ($user->role === User::ROLE_WALI_KELAS) {
            $query->whereIn('class_id', $user->assignedClasses()->pluck('school_classes.id'));
        }

        return $query;
    }

    private function allowedClasses(Request $request)
    {
        $query = SchoolClass::where('is_active', true)->orderBy('grade_level')->orderBy('name');

        if ($request->user()->role === User::ROLE_WALI_KELAS) {
            $query->whereIn('id', $request->user()->assignedClasses()->pluck('school_classes.id'));
        } elseif ($request->user()->role === User::ROLE_STUDENT_PARENT) {
            $query->whereKey($request->user()->student?->class_id);
        }

        return $query->get();
    }

    public function index(Request $request)
    {
        $query = $this->visibleStudents($request);

        if ($request->filled('q')) {
            $term = trim($request->string('q')->toString());
            $query->where(fn ($q) => $q->where('name', 'ilike', "%{$term}%")
                ->orWhere('nis', 'ilike', "%{$term}%")
                ->orWhere('nisn', 'ilike', "%{$term}%"));
        }
        if ($request->filled('class_id')) {
            $query->where('class_id', $request->integer('class_id'));
        }
        if ($request->filled('status')) {
            $query->where('is_active', $request->string('status')->toString() === 'aktif');
        }

        return view('students.index', [
            'students' => $query->paginate(15)->withQueryString(),
            'classes' => $this->allowedClasses($request),
            'canManage' => in_array($request->user()->role, [User::ROLE_IT_ADMIN, User::ROLE_WALI_KELAS], true),
            'isAdmin' => $request->user()->isAdmin(),
        ]);
    }


    public function export(Request $request)
    {
        return Excel::download(new StudentsExport($this->visibleStudents($request)), 'data-siswa.xlsx');
    }

    public function import(Request $request)
    {
        // Pastikan hanya IT Admin yang dapat melakukan import.
        abort_unless($request->user()->isAdmin(), 403);

        // Menambah batas waktu proses import menjadi 5 menit.
        set_time_limit(300);
        ini_set('max_execution_time', '300');

        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:10240'],
        ]);

        $import = new StudentsImport($request->user());

        Excel::import(
            $import,
            $request->file('file')
        );

        $imported = $import->importedCount();
        $skipped = $import->skippedDuplicateCount();

        Audit::write(
            'import',
            'students',
            "Import siswa: {$imported} berhasil, {$skipped} dilewati karena duplikat."
        );

        $message = "{$imported} data siswa berhasil diimpor.";

        if ($skipped > 0) {
            $message .= " {$skipped} data dilewati karena NISN atau NIS sudah terdaftar.";
        }

        return redirect()
            ->route('students.index')
            ->with('success', $message);
    }

    public function create(Request $request)
    {
        abort_unless(in_array($request->user()->role, [User::ROLE_IT_ADMIN, User::ROLE_WALI_KELAS], true), 403);
        return view('students.form', ['student' => new Student(), 'classes' => $this->allowedClasses($request), 'editing' => false]);
    }

    public function store(Request $request)
    {
        abort_unless(in_array($request->user()->role, [User::ROLE_IT_ADMIN, User::ROLE_WALI_KELAS], true), 403);

        $data = $request->validate([
            'nisn' => ['required', 'string', 'max:20', 'unique:students,nisn', 'unique:users,username'],
            'nis' => ['required', 'string', 'max:30', 'unique:students,nis'],
            'gender' => ['required', Rule::in(['L', 'P'])],
            'name' => ['required', 'string', 'max:255'],
            'class_id' => ['required', 'exists:school_classes,id'],
        ], [
            'nisn.unique' => 'NISN sudah digunakan oleh siswa lain.',
            'nis.unique' => 'NIS sudah digunakan oleh siswa lain.',
            'class_id.required' => 'Kelas wajib dipilih.',
        ]);

        abort_unless($request->user()->canAccessClass((int) $data['class_id']), 403, 'Anda hanya dapat mengelola siswa pada kelas yang ditugaskan.');

        $student = DB::transaction(function () use ($data) {
            $student = Student::create($data + ['is_active' => true]);

            // Akun siswa/orang tua memakai NISN sebagai username dan kata sandi awal.
            User::create([
                'name' => $student->name,
                'username' => $student->nisn,
                'password' => $student->nisn,
                'role' => User::ROLE_STUDENT_PARENT,
                'student_id' => $student->id,
                'is_active' => true,
            ]);

            $schoolClass = SchoolClass::with('academicYear')->find($student->class_id);
            if ($schoolClass) {
                StudentEnrollment::create([
                    'student_id' => $student->id,
                    'school_class_id' => $schoolClass->id,
                    'academic_year_id' => $schoolClass->academic_year_id,
                    'start_date' => now()->toDateString(),
                ]);
            }

            return $student;
        });

        Audit::write('create', 'students', "Menambahkan data siswa {$student->name}.");
        return redirect()->route('students.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Request $request, Student $student)
    {
        abort_unless($request->user()->canViewStudent($student), 403);
        $student->load([
            'schoolClass.academicYear',
            'disciplineRecords.category', 'disciplineRecords.recorder',
            'achievements.category', 'positiveBehaviors.category',
            'enrollments.schoolClass', 'enrollments.academicYear',
        ]);

        return view('students.show', compact('student'));
    }

    public function edit(Request $request, Student $student)
    {
        abort_unless(in_array($request->user()->role, [User::ROLE_IT_ADMIN, User::ROLE_WALI_KELAS], true), 403);
        abort_unless($request->user()->canViewStudent($student), 403);

        return view('students.form', [
            'student' => $student,
            'classes' => $this->allowedClasses($request),
            'editing' => true,
        ]);
    }

    public function update(Request $request, Student $student)
    {
        abort_unless(in_array($request->user()->role, [User::ROLE_IT_ADMIN, User::ROLE_WALI_KELAS], true), 403);
        abort_unless($request->user()->canViewStudent($student), 403);

        $data = $request->validate([
            'nisn' => ['required', 'string', 'max:20', Rule::unique('students', 'nisn')->ignore($student->id), Rule::unique('users', 'username')->ignore($student->user?->id)],
            'nis' => ['required', 'string', 'max:30', Rule::unique('students', 'nis')->ignore($student->id)],
            'gender' => ['required', Rule::in(['L', 'P'])],
            'name' => ['required', 'string', 'max:255'],
            'class_id' => ['required', 'exists:school_classes,id'],
        ]);

        abort_unless($request->user()->canAccessClass((int) $data['class_id']), 403, 'Anda hanya dapat memindahkan siswa ke kelas yang ditugaskan.');

        DB::transaction(function () use ($student, $data) {
            $oldClassId = $student->class_id;
            $student->update($data);
            $student->user?->update([
                'name' => $student->name,
                'username' => $student->nisn,
            ]);

            if ((int) $oldClassId !== (int) $student->class_id) {
                $oldEnrollment = $student->enrollments()->whereNull('end_date')->latest()->first();
                $oldEnrollment?->update(['end_date' => now()->toDateString()]);

                $newClass = SchoolClass::find($student->class_id);
                if ($newClass) {
                    StudentEnrollment::updateOrCreate(
                        ['student_id' => $student->id, 'academic_year_id' => $newClass->academic_year_id],
                        ['school_class_id' => $newClass->id, 'start_date' => now()->toDateString(), 'end_date' => null]
                    );
                }
            }
        });

        Audit::write('update', 'students', "Memperbarui data siswa {$student->fresh()->name}.");
        return redirect()->route('students.show', $student)->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function archive(Request $request, Student $student)
    {
        abort_unless($request->user()->isAdmin(), 403);
        $student->update(['is_active' => false]);
        $student->user?->update(['is_active' => false]);

        Audit::write('archive', 'students', "Mengarsipkan data siswa {$student->name}.");
        return back()->with('success', 'Data siswa berhasil diarsipkan.');
    }

    public function destroy(Request $request, Student $student)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Hanya IT Admin yang dapat menghapus data siswa.');

        $studentName = $student->name;

        DB::transaction(function () use ($student) {
            // Pertahankan prestasi tim milik siswa lain. Prestasi yang hanya
            // terhubung ke siswa ini ikut dihapus bersama bukti lokalnya.
            $student->load('achievements');
            foreach ($student->achievements as $achievement) {
                if ($achievement->students()->count() <= 1) {
                    if ($achievement->proof_path) {
                        Storage::disk('public')->delete($achievement->proof_path);
                    }
                    $achievement->delete();
                } else {
                    $achievement->students()->detach($student->id);
                }
            }

            $student->user?->delete();
            $student->delete();
        });

        Audit::write('delete', 'students', "Menghapus data siswa {$studentName}.");
        return redirect()->route('students.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}
