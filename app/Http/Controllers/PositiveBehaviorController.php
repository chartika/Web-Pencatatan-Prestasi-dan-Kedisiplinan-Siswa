<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\PositiveBehavior;
use App\Models\Student;
use App\Models\User;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PositiveBehaviorController extends Controller
{
    public function index(Request $request)
    {
        $query = PositiveBehavior::with(['student.schoolClass', 'category', 'recorder'])->latest('behavior_date');
        $user = $request->user();

        if ($user->role === User::ROLE_STUDENT_PARENT) {
            $query->where('student_id', $user->student_id);
        } elseif ($user->role === User::ROLE_WALI_KELAS) {
            $query->whereHas('student', fn ($q) => $q->whereIn('class_id', $user->assignedClasses()->pluck('school_classes.id')));
        }

        $students = Student::where('is_active', true)->orderBy('name');
        if ($user->role === User::ROLE_STUDENT_PARENT) {
            $students->whereKey($user->student_id);
        } elseif ($user->role === User::ROLE_WALI_KELAS) {
            $students->whereIn('class_id', $user->assignedClasses()->pluck('school_classes.id'));
        }

        return view('positive-behaviors.index', [
            'records' => $query->paginate(15)->withQueryString(),
            'students' => $students->get(),
            'categories' => Category::where('type', 'student_note')->where('is_active', true)->orderBy('name')->get(),
            'canCreate' => in_array($user->role, [User::ROLE_IT_ADMIN, User::ROLE_WALI_KELAS], true),
        ]);
    }

    public function store(Request $request)
    {
        // Hanya IT Admin dan Guru Wali yang dapat membuat catatan.
        abort_unless(
            in_array(
                $request->user()->role,
                [User::ROLE_IT_ADMIN, User::ROLE_WALI_KELAS],
                true
            ),
            403
        );

        // Validasi data dari form.
        // Satu kali submit dapat memuat beberapa ID siswa.
        $data = $request->validate([
            'student_ids' => ['required', 'array', 'min:1'],
            'student_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:students,id',
            ],
            'category_id' => ['nullable', 'exists:categories,id'],
            'behavior_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:5000'],
        ]);

        $user = $request->user();

        // Mengambil seluruh siswa yang dipilih beserta kelasnya.
        $students = Student::with('schoolClass')
            ->whereIn('id', $data['student_ids'])
            ->get()
            ->keyBy('id');

        // Memastikan semua siswa yang dipilih ditemukan.
        abort_unless(
            $students->count() === count($data['student_ids']),
            422,
            'Data siswa tidak ditemukan.'
        );

        // Memastikan semua siswa termasuk dalam cakupan akses pengguna.
        foreach ($students as $student) {
            abort_unless(
                $user->canViewStudent($student),
                403,
                'Siswa tidak termasuk cakupan akses Anda.'
            );
        }

        // Memastikan kategori merupakan kategori catatan siswa yang aktif.
        if (!empty($data['category_id'])) {
            abort_unless(
                Category::whereKey($data['category_id'])
                    ->where('type', 'student_note')
                    ->where('is_active', true)
                    ->exists(),
                422,
                'Kategori catatan tidak sesuai.'
            );
        }

        // Menyimpan satu catatan untuk setiap siswa.
        // Semua catatan disimpan dalam satu transaksi database.
        DB::transaction(function () use ($data, $students, $user) {

            foreach ($data['student_ids'] as $studentId) {
                $student = $students->get($studentId);

                PositiveBehavior::create([
                    'student_id' => $student->id,
                    'category_id' => $data['category_id'] ?? null,
                    'behavior_date' => $data['behavior_date'],
                    'description' => $data['description'],
                    'class_name_snapshot' => $student->schoolClass?->name,
                    'recorded_by' => $user->id,
                ]);
            }
        });

        // Mencatat aktivitas ke audit log.
        $studentNames = $students->pluck('name')->implode(', ');

        Audit::write(
            'create',
            'positive_behaviors',
            "Menambahkan catatan perilaku positif untuk: {$studentNames}."
        );

        return redirect()
            ->route('positive-behaviors.index')
            ->with(
                'success',
                'Catatan perilaku positif berhasil disimpan untuk '
                . $students->count() . ' siswa.'
            );
    }
}
