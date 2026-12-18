<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\DisciplineRecord;
use App\Models\Student;
use App\Models\User;
use App\Exports\DisciplineExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DisciplineController extends Controller
{
    private function visibleRecords(Request $request)
    {
        $query = DisciplineRecord::with(['student.schoolClass', 'category', 'recorder'])->latest('incident_date');
        $user = $request->user();

        if ($user->role === User::ROLE_STUDENT_PARENT) {
            $query->where('student_id', $user->student_id);
        } elseif ($user->role === User::ROLE_WALI_KELAS) {
            $classIds = $user->assignedClasses()->pluck('school_classes.id');
            $query->whereHas('student', fn ($q) => $q->whereIn('class_id', $classIds));
        }

        return $query;
    }

    public function index(Request $request)
    {
        $students = Student::query()->where('is_active', true)->orderBy('name');
        if ($request->user()->role === User::ROLE_STUDENT_PARENT) {
            $students->whereKey($request->user()->student_id);
        } elseif ($request->user()->role === User::ROLE_WALI_KELAS) {
            $students->whereIn('class_id', $request->user()->assignedClasses()->pluck('school_classes.id'));
        }

        return view('discipline.index', [
            'records' => $this->visibleRecords($request)->paginate(15)->withQueryString(),
            'students' => $students->get(),
            'categories' => Category::where('type', 'discipline')->where('is_active', true)->orderBy('name')->get(),
            'canCreate' => in_array($request->user()->role, [User::ROLE_IT_ADMIN, User::ROLE_WALI_KELAS, User::ROLE_GURU_PIKET], true),
            'isAdmin' => $request->user()->isAdmin(),
        ]);
    }

    public function export(Request $request)
    {
        return Excel::download(
            new DisciplineExport($this->visibleRecords($request)),
            'catatan-kedisiplinan.xlsx'
        );
    }

    public function store(Request $request)
    {
        // Memastikan hanya role yang memiliki kewenangan
        // yang dapat membuat catatan kedisiplinan.
        abort_unless(
            in_array(
                $request->user()->role,
                [
                    User::ROLE_IT_ADMIN,
                    User::ROLE_WALI_KELAS,
                    User::ROLE_GURU_PIKET
                ],
                true
            ),
            403
        );

        // Validasi data dari form.
        // student_ids harus berupa array karena bisa memilih beberapa siswa.
        $data = $request->validate([
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:students,id'
            ],
            'category_id' => ['nullable', 'exists:categories,id'],
            'severity' => ['required', 'in:Ringan,Sedang,Berat'],
            'description' => ['required', 'string', 'max:5000'],
            'counseling_notes' => ['nullable', 'string', 'max:5000'],
            'follow_up_action' => ['nullable', 'string', 'max:5000'],
        ]);

        $user = $request->user();

        // Mengambil seluruh siswa yang dipilih beserta kelasnya.
        $students = Student::with('schoolClass')
            ->whereIn('id', $data['student_ids'])
            ->get()
            ->keyBy('id');

        // Memastikan semua siswa yang dipilih masih tersedia.
        abort_unless(
            $students->count() === count($data['student_ids']),
            422,
            'Data siswa tidak ditemukan.'
        );

        // Memeriksa hak akses untuk setiap siswa.
        foreach ($students as $student) {
            $canRecordForStudent = $user->role === User::ROLE_GURU_PIKET
                ? $student->is_active
                : $user->canViewStudent($student);

            abort_unless(
                $canRecordForStudent,
                403,
                'Siswa tidak termasuk cakupan akses Anda.'
            );
        }

        // Memastikan kategori merupakan kategori kedisiplinan yang aktif.
        if (!empty($data['category_id'])) {
            abort_unless(
                Category::whereKey($data['category_id'])
                    ->where('type', 'discipline')
                    ->where('is_active', true)
                    ->exists(),
                422,
                'Kategori tidak sesuai.'
            );
        }

        // Menggunakan waktu pencatatan yang sama untuk semua siswa.
        $incidentDate = now();

        // Menyimpan satu catatan untuk setiap siswa.
        // Apabila salah satu gagal, seluruh penyimpanan dibatalkan.
        DB::transaction(function () use (
            $students,
            $data,
            $user,
            $incidentDate
        ) {
            foreach ($data['student_ids'] as $studentId) {
                $student = $students->get($studentId);

                DisciplineRecord::create([
                    'student_id' => $student->id,
                    'category_id' => $data['category_id'] ?? null,
                    'severity' => $data['severity'],
                    'description' => $data['description'],
                    'counseling_notes' => $data['counseling_notes'] ?? null,
                    'follow_up_action' => $data['follow_up_action'] ?? null,
                    'class_name_snapshot' => $student->schoolClass?->name,
                    'incident_date' => $incidentDate,
                    'recorded_by' => $user->id,
                    'status' => 'Belum Ditindaklanjuti',
                ]);
            }
        });

        // Mencatat aktivitas ke audit log.
        Audit::write(
            'create',
            'discipline',
            "Mencatat kedisiplinan untuk {$students->count()} siswa."
        );

        return redirect()
            ->route('discipline.index')
            ->with(
                'success',
                'Catatan kedisiplinan berhasil disimpan untuk '
                . $students->count() . ' siswa.'
            );
    }

    public function edit(Request $request, DisciplineRecord $record)
    {
        $this->authorizeRecord($request, $record, 'edit');
        return view('discipline.edit', [
            'record' => $record->load('student'),
            'students' => Student::whereKey($record->student_id)->get(),
            'categories' => Category::where('type', 'discipline')->where('is_active', true)->get(),
        ]);
    }

    public function update(Request $request, DisciplineRecord $record)
    {
        $this->authorizeRecord($request, $record, 'edit');

        $data = $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'severity' => ['required', 'in:Ringan,Sedang,Berat'],
            'description' => ['required', 'string', 'max:5000'],
            'counseling_notes' => ['nullable', 'string', 'max:5000'],
            'follow_up_action' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', 'in:Belum Ditindaklanjuti,Dalam Proses,Selesai'],
        ]);

        if ($data['category_id']) {
            abort_unless(Category::whereKey($data['category_id'])->where('type', 'discipline')->where('is_active', true)->exists(), 422, 'Kategori tidak sesuai.');
        }

        $record->update($data);
        Audit::write('update', 'discipline', "Memperbarui catatan kedisiplinan #{$record->id}.");
        return redirect()->route('discipline.index')->with('success', 'Catatan kedisiplinan berhasil diperbarui.');
    }

    public function destroy(Request $request, DisciplineRecord $record)
    {
        abort_unless($request->user()->isAdmin(), 403, 'Hanya IT Admin yang dapat menghapus catatan.');
        $record->delete();
        Audit::write('delete', 'discipline', "Menghapus catatan kedisiplinan #{$record->id}.");
        return back()->with('success', 'Catatan kedisiplinan berhasil dihapus.');
    }

    private function authorizeRecord(Request $request, DisciplineRecord $record, string $action): void
    {
        $user = $request->user();
        if ($user->isAdmin()) {
            return;
        }

        $ownRecord = (int) $record->recorded_by === (int) $user->id;
        $withinClass = $user->role !== User::ROLE_WALI_KELAS
            || ($record->student && $user->canViewStudent($record->student));

        abort_unless(
            in_array($user->role, [User::ROLE_WALI_KELAS, User::ROLE_GURU_PIKET], true)
            && $ownRecord
            && $withinClass,
            403,
            'Anda hanya dapat mengedit catatan milik sendiri pada kelas yang menjadi cakupan akses.'
        );
    }
}
