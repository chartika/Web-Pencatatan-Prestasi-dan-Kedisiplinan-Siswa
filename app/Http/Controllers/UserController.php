<?php

namespace App\Http\Controllers;

use App\Imports\UsersImport;
use App\Models\SchoolClass;
use App\Models\User;
use App\Support\Audit;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index', [
            'users' => User::with('assignedClasses')
                ->whereIn('role', [
                    User::ROLE_IT_ADMIN,
                    User::ROLE_WALI_KELAS,
                    User::ROLE_GURU_PIKET,
                    User::ROLE_KEPALA_SEKOLAH,
                ])
                ->orderBy('role')
                ->orderBy('name')
                ->paginate(20),

            'classes' => SchoolClass::with('academicYear')
                ->where('is_active', true)
                ->orderBy('grade_level')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            // Nama pengguna sekaligus digunakan sebagai username.
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('users', 'username'),
            ],

            'password' => ['required', 'string', 'min:8', 'max:100'],

            'role' => [
                'required',
                Rule::in([
                    User::ROLE_IT_ADMIN,
                    User::ROLE_WALI_KELAS,
                    User::ROLE_GURU_PIKET,
                    User::ROLE_KEPALA_SEKOLAH,
                ]),
            ],

            'class_ids' => ['nullable', 'array'],
            'class_ids.*' => ['integer', 'exists:school_classes,id'],
        ], [
            'name.unique' => 'Nama tersebut sudah digunakan sebagai username.',
            'name.max' => 'Nama pengguna maksimal 100 karakter.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        if (
            $data['role'] === User::ROLE_GURU_PIKET
            && User::where('role', User::ROLE_GURU_PIKET)->exists()
        ) {
            return back()
                ->withErrors([
                    'role' => 'Akun Guru Piket bersama sudah tersedia. Gunakan akun yang ada.',
                ])
                ->withInput();
        }

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'username' => $data['name'],
                'password' => $data['password'],
                'role' => $data['role'],
                'is_active' => true,
            ]);

            // Penugasan kelas hanya berlaku untuk Wali Kelas.
            if ($user->role === User::ROLE_WALI_KELAS) {
                $this->syncClasses($user, $data['class_ids'] ?? []);
            }

            return $user;
        });

        Audit::write(
            'create',
            'users',
            "Membuat akun {$user->name} ({$user->displayRole()})."
        );

        return back()->with('success', 'Akun pengguna berhasil dibuat.');
    }

    public function update(Request $request, User $user)
    {
        abort_unless(in_array($user->role, [
            User::ROLE_IT_ADMIN,
            User::ROLE_WALI_KELAS,
            User::ROLE_GURU_PIKET,
            User::ROLE_KEPALA_SEKOLAH,
        ], true), 404);

        $data = $request->validate([
            // Ketika nama diubah, username juga akan mengikuti nama baru.
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('users', 'username')->ignore($user->id),
            ],

            'password' => ['nullable', 'string', 'min:8', 'max:100'],
            'is_active' => ['required', 'boolean'],

            'class_ids' => ['nullable', 'array'],
            'class_ids.*' => ['integer', 'exists:school_classes,id'],
        ], [
            'name.unique' => 'Nama tersebut sudah digunakan sebagai username.',
            'name.max' => 'Nama pengguna maksimal 100 karakter.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);

        DB::transaction(function () use ($data, $user) {
            $update = [
                'name' => $data['name'],
                'username' => $data['name'],
                'is_active' => $data['is_active'],
            ];

            if (!empty($data['password'])) {
                $update['password'] = $data['password'];
            }

            $user->update($update);

            // Penugasan kelas hanya dikelola untuk akun Wali Kelas.
            if ($user->role === User::ROLE_WALI_KELAS) {
                $this->syncClasses($user, $data['class_ids'] ?? []);
            }
        });

        Audit::write(
            'update',
            'users',
            "Memperbarui akun {$user->name}."
        );

        return back()->with('success', 'Akun pengguna berhasil diperbarui.');
    }

    /**
     * Import akun pengguna dari file Excel.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:xlsx,xls,csv',
                'max:5120',
            ],
        ], [
            'file.required' => 'Pilih file Excel terlebih dahulu.',
            'file.mimes' => 'File harus berformat XLSX, XLS, atau CSV.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $import = new UsersImport();

        Excel::import($import, $request->file('file'));

        $jumlah = $import->importedCount();

        Audit::write(
            'import',
            'users',
            "Mengimpor {$jumlah} akun pengguna melalui file Excel."
        );

        return back()->with(
            'success',
            "{$jumlah} akun pengguna berhasil diimpor."
        );
    }

    /**
     * Menghapus akun pengguna.
     */
    public function destroy(User $user)
    {
        abort_unless(in_array($user->role, [
            User::ROLE_IT_ADMIN,
            User::ROLE_WALI_KELAS,
            User::ROLE_GURU_PIKET,
            User::ROLE_KEPALA_SEKOLAH,
        ], true), 404);

        // Mencegah pengguna menghapus akun yang sedang digunakan.
        if ((int) auth()->id() === (int) $user->id) {
            return back()->withErrors([
                'delete' => 'Akun yang sedang digunakan tidak dapat dihapus.',
            ]);
        }

        // Minimal harus ada satu akun IT Admin.
        if (
            $user->role === User::ROLE_IT_ADMIN
            && User::where('role', User::ROLE_IT_ADMIN)->count() <= 1
        ) {
            return back()->withErrors([
                'delete' => 'Akun IT Admin terakhir tidak dapat dihapus.',
            ]);
        }

        // Menjaga riwayat aktivitas dan kategori yang dibuat pengguna.
        if (
            $user->disciplineRecords()->exists()
            || $user->createdCategories()->exists()
        ) {
            return back()->withErrors([
                'delete' => 'Akun tidak dapat dihapus karena masih memiliki riwayat catatan atau kategori yang dibuat.',
            ]);
        }

        $userName = $user->name;

        DB::transaction(function () use ($user) {
            // Hapus hubungan penugasan kelas terlebih dahulu.
            $user->assignedClasses()->detach();

            $user->delete();
        });

        Audit::write(
            'delete',
            'users',
            "Menghapus akun {$userName}."
        );

        return back()->with('success', 'Akun pengguna berhasil dihapus.');
    }
    
    /**
     * Menyimpan penugasan kelas untuk Wali Kelas.
     */
    private function syncClasses(User $user, array $classIds): void
    {
        $classes = SchoolClass::whereIn('id', $classIds)->get();

        $sync = [];

        foreach ($classes as $class) {
            $sync[$class->id] = [
                'academic_year_id' => $class->academic_year_id,
            ];
        }

        $user->assignedClasses()->sync($sync);
    }
}