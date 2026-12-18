<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\StudentEnrollment;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SchoolClassController extends Controller
{
    public function index()
    {
        return view('classes.index', [
            'classes' => SchoolClass::with('academicYear')
                ->withCount('students')
                ->orderByDesc('academic_year_id')
                ->orderBy('grade_level')
                ->orderBy('name')
                ->paginate(20),

            'academicYears' => AcademicYear::orderByDesc('start_date')->get(),
        ]);
    }

    // Menambahkan kelas baru.
    public function store(Request $request)
    {
        $data = $request->validate([
            'grade_level' => ['required', 'integer', 'between:1,6'],
            'name' => [
                'required',
                'string',
                'max:30',
                Rule::unique('school_classes', 'name')
                    ->where(fn ($q) => $q->where(
                        'academic_year_id',
                        $request->input('academic_year_id')
                    )),
            ],
            'alias' => ['nullable', 'string', 'max:100'],
            'academic_year_id' => ['required', 'exists:academic_years,id'],
        ]);

        $class = SchoolClass::create($data + ['is_active' => true]);

        Audit::write(
            'create',
            'classes',
            "Menambahkan kelas {$class->name}."
        );

        return back()->with('success', 'Kelas berhasil ditambahkan.');
    }

    // Menampilkan pratinjau kenaikan kelas.
    public function promotionPreview(Request $request)
    {
        $data = $request->validate([
            'from_class_id' => ['required', 'exists:school_classes,id'],
            'to_class_id' => [
                'required',
                'different:from_class_id',
                'exists:school_classes,id',
            ],
        ]);

        $source = SchoolClass::with('academicYear')
            ->findOrFail($data['from_class_id']);

        $target = SchoolClass::with('academicYear')
            ->findOrFail($data['to_class_id']);

        abort_if(
            (int) $source->academic_year_id === (int) $target->academic_year_id,
            422,
            'Kelas tujuan kenaikan harus berada pada tahun ajaran yang berbeda.'
        );

        $students = $source->students()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view(
            'classes.promote-preview',
            compact('source', 'target', 'students')
        );
    }

    // Memindahkan siswa secara massal ke kelas tahun ajaran berikutnya.
    public function promote(Request $request)
    {
        $data = $request->validate([
            'from_class_id' => ['required', 'exists:school_classes,id'],
            'to_class_id' => [
                'required',
                'different:from_class_id',
                'exists:school_classes,id',
            ],
        ]);

        $source = SchoolClass::findOrFail($data['from_class_id']);
        $target = SchoolClass::findOrFail($data['to_class_id']);

        abort_if(
            (int) $source->id === (int) $target->id,
            422,
            'Kelas asal dan tujuan harus berbeda.'
        );

        abort_if(
            (int) $source->academic_year_id === (int) $target->academic_year_id,
            422,
            'Kelas tujuan kenaikan harus berada pada tahun ajaran yang berbeda agar riwayat kelas tetap terjaga.'
        );

        $moved = DB::transaction(function () use ($source, $target) {
            $students = $source->students()
                ->where('is_active', true)
                ->get();

            foreach ($students as $student) {
                $currentEnrollment = $student->enrollments()
                    ->whereNull('end_date')
                    ->latest()
                    ->first();

                $currentEnrollment?->update([
                    'end_date' => now()->toDateString(),
                ]);

                $student->update([
                    'class_id' => $target->id,
                ]);

                StudentEnrollment::updateOrCreate(
                    [
                        'student_id' => $student->id,
                        'academic_year_id' => $target->academic_year_id,
                    ],
                    [
                        'school_class_id' => $target->id,
                        'start_date' => now()->toDateString(),
                        'end_date' => null,
                    ]
                );
            }

            return $students->count();
        });

        Audit::write(
            'promote',
            'classes',
            "Memindahkan {$moved} siswa dari kelas {$source->name} ke {$target->name}."
        );

        return back()->with(
            'success',
            "{$moved} siswa berhasil dipindahkan ke kelas {$target->name}."
        );
    }

    // Memperbarui data kelas dan Tahun Ajaran.
    public function update(Request $request, SchoolClass $schoolClass)
    {
        $data = $request->validate([
            'grade_level' => ['required', 'integer', 'between:1,6'],
            'name' => [
                'required',
                'string',
                'max:30',
                Rule::unique('school_classes', 'name')
                    ->where(fn ($q) => $q->where(
                        'academic_year_id',
                        $request->input('academic_year_id')
                    ))
                    ->ignore($schoolClass->id),
            ],
            'alias' => ['nullable', 'string', 'max:100'],
            'academic_year_id' => [
                'required',
                'exists:academic_years,id',
            ],
            'is_active' => ['required', 'boolean'],
        ]);

        $oldAcademicYearId = (int) $schoolClass->academic_year_id;
        $newAcademicYearId = (int) $data['academic_year_id'];

        // Periksa relasi jika Tahun Ajaran kelas akan diganti.
        if ($oldAcademicYearId !== $newAcademicYearId) {
            $hasStudents = $schoolClass->students()->exists();

            $hasEnrollments = DB::table('student_enrollments')
                ->where('school_class_id', $schoolClass->id)
                ->exists();

            $hasAssignments = DB::table('class_user')
                ->where('school_class_id', $schoolClass->id)
                ->exists();

            if ($hasStudents || $hasEnrollments || $hasAssignments) {
                return back()
                    ->withErrors([
                        'academic_year_id' => 'Tahun Ajaran kelas tidak dapat diganti karena kelas masih memiliki siswa, riwayat siswa, atau penugasan Wali Kelas. Gunakan fitur Kenaikan Kelas Massal untuk memindahkan siswa.',
                    ])
                    ->withInput();
            }
        }

        $schoolClass->update($data);

        Audit::write(
            'update',
            'classes',
            "Memperbarui kelas {$schoolClass->name}."
        );

        return back()->with(
            'success',
            'Data kelas berhasil diperbarui.'
        );
    }

    // Menghapus kelas yang belum digunakan.
    public function destroy(SchoolClass $schoolClass)
    {
        $hasStudents = $schoolClass->students()->exists();

        $hasEnrollments = DB::table('student_enrollments')
            ->where('school_class_id', $schoolClass->id)
            ->exists();

        $hasAssignments = DB::table('class_user')
            ->where('school_class_id', $schoolClass->id)
            ->exists();

        if ($hasStudents || $hasEnrollments || $hasAssignments) {
            return back()->withErrors([
                'delete' => "Kelas {$schoolClass->name} tidak dapat dihapus karena masih memiliki siswa, riwayat siswa, atau penugasan Wali Kelas.",
            ]);
        }

        $className = $schoolClass->name;
        $academicYearName = $schoolClass->academicYear?->name;

        DB::transaction(function () use ($schoolClass) {
            $schoolClass->delete();
        });

        Audit::write(
            'delete',
            'classes',
            "Menghapus kelas {$className} dari Tahun Ajaran {$academicYearName}."
        );

        return back()->with(
            'success',
            "Kelas {$className} berhasil dihapus."
        );
    }
}