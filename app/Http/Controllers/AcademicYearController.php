<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Semester;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AcademicYearController extends Controller
{
    public function index()
    {
        return view('academic-years.index', [
            'years' => AcademicYear::with('semesters')
                ->orderByDesc('start_date')
                ->paginate(20),
        ]);
    }

    // Menampilkan halaman edit tahun ajaran.
    public function edit(AcademicYear $academicYear)
    {
        return view('academic-years.edit', compact('academicYear'));
    }

    // Menambahkan tahun ajaran beserta Semester Ganjil dan Genap.
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:20', 'unique:academic_years,name'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $year = DB::transaction(function () use ($data) {
            $year = AcademicYear::create($data + [
                'is_active' => false,
            ]);

            $year->semesters()->createMany([
                ['name' => 'Ganjil'],
                ['name' => 'Genap'],
            ]);

            return $year;
        });

        Audit::write(
            'create',
            'academic_years',
            "Menambahkan tahun ajaran {$year->name}."
        );

        return back()->with(
            'success',
            'Tahun ajaran dan semester berhasil ditambahkan.'
        );
    }

    // Memperbarui data tahun ajaran.
    public function update(Request $request, AcademicYear $academicYear)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:20',
                Rule::unique('academic_years', 'name')
                    ->ignore($academicYear->id),
            ],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $academicYear->update($data);

        Audit::write(
            'update',
            'academic_years',
            "Memperbarui tahun ajaran {$academicYear->name}."
        );

        return redirect()
            ->route('academic-years.index')
            ->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    // Mengaktifkan tahun ajaran dan menonaktifkan tahun ajaran lainnya.
    public function activate(Request $request, AcademicYear $academicYear)
    {
        DB::transaction(function () use ($academicYear) {
            AcademicYear::query()->update([
                'is_active' => false,
            ]);

            $academicYear->update([
                'is_active' => true,
            ]);
        });

        Audit::write(
            'activate',
            'academic_years',
            "Mengaktifkan tahun ajaran {$academicYear->name}."
        );

        return back()->with(
            'success',
            'Tahun ajaran aktif berhasil diperbarui.'
        );
    }

    // Menghapus tahun ajaran yang sudah tidak digunakan.
    public function destroy(AcademicYear $academicYear)
    {
        if ($academicYear->is_active) {
            return back()->withErrors([
                'delete' => 'Tahun ajaran yang sedang aktif tidak dapat dihapus. Aktifkan tahun ajaran lain terlebih dahulu.',
            ]);
        }

        $hasClasses = $academicYear->classes()->exists();

        $hasAssignments = DB::table('class_user')
            ->where('academic_year_id', $academicYear->id)
            ->exists();

        $hasEnrollments = DB::table('student_enrollments')
            ->where('academic_year_id', $academicYear->id)
            ->exists();

        if ($hasClasses || $hasAssignments || $hasEnrollments) {
            return back()->withErrors([
                'delete' => 'Tahun ajaran tidak dapat dihapus karena masih terhubung dengan kelas, penugasan Wali Kelas, atau riwayat siswa.',
            ]);
        }

        $yearName = $academicYear->name;

        DB::transaction(function () use ($academicYear) {
            $academicYear->semesters()->delete();
            $academicYear->delete();
        });

        Audit::write(
            'delete',
            'academic_years',
            "Menghapus tahun ajaran {$yearName}."
        );

        return back()->with(
            'success',
            'Tahun ajaran berhasil dihapus.'
        );
    }

    // Menampilkan halaman edit semester.
    public function editSemester(Semester $semester)
    {
        $semester->load('academicYear');

        return view('academic-years.edit-semester', compact('semester'));
    }

    // Memperbarui nama semester.
    public function updateSemester(Request $request, Semester $semester)
    {
        $data = $request->validate([
            'name' => [
                'required',
                Rule::in(['Ganjil', 'Genap']),
                Rule::unique('semesters', 'name')
                    ->where('academic_year_id', $semester->academic_year_id)
                    ->ignore($semester->id),
            ],
        ], [
            'name.in' => 'Nama semester hanya boleh Ganjil atau Genap.',
            'name.unique' => 'Semester tersebut sudah tersedia pada tahun ajaran ini.',
        ]);

        $oldName = $semester->name;

        $semester->update($data);

        Audit::write(
            'update',
            'academic_years',
            "Mengubah semester {$oldName} menjadi {$semester->name}."
        );

        return redirect()
            ->route('academic-years.index')
            ->with('success', 'Semester berhasil diperbarui.');
    }

    // Menghapus semester jika belum digunakan dalam riwayat siswa.
    public function destroySemester(Semester $semester)
    {
        $hasEnrollments = DB::table('student_enrollments')
            ->where('semester_id', $semester->id)
            ->exists();

        if ($hasEnrollments) {
            return back()->withErrors([
                'delete' => "Semester {$semester->name} tidak dapat dihapus karena masih digunakan dalam riwayat siswa.",
            ]);
        }

        $semesterName = $semester->name;
        $yearName = $semester->academicYear->name;

        $semester->delete();

        Audit::write(
            'delete',
            'academic_years',
            "Menghapus semester {$semesterName} dari tahun ajaran {$yearName}."
        );

        return back()->with(
            'success',
            'Semester berhasil dihapus.'
        );
    }
}