<?php

namespace App\Imports;

use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class UsersImport implements ToCollection, WithHeadingRow
{
    private int $importedCount = 0;

    public function importedCount(): int
    {
        return $this->importedCount;
    }

    public function collection(Collection $rows): void
    {
        $preparedUsers = [];
        $usedUsernames = [];
        $guruPiketInFile = false;

        $guruPiketExists = User::where(
            'role',
            User::ROLE_GURU_PIKET
        )->exists();

        /*
         * Tahap pertama:
         * Memeriksa seluruh isi file sebelum menyimpan data.
         * Jika ada kesalahan, tidak ada akun yang dibuat.
         */
        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;

            $name = trim((string) ($row['nama_pengguna'] ?? ''));
            $password = (string) ($row['password'] ?? '');
            $role = trim((string) ($row['peran'] ?? ''));
            $classText = trim((string) ($row['kelas'] ?? ''));

            // Lewati baris yang benar-benar kosong.
            if (
                blank($name)
                && blank($password)
                && blank($role)
                && blank($classText)
            ) {
                continue;
            }

            if (blank($name) || blank($password) || blank($role)) {
                throw ValidationException::withMessages([
                    'file' => "Baris {$rowNumber}: Nama Pengguna, Password, dan Peran wajib diisi.",
                ]);
            }

            if (mb_strlen($name) > 100) {
                throw ValidationException::withMessages([
                    'file' => "Baris {$rowNumber}: Nama Pengguna maksimal 100 karakter.",
                ]);
            }

            if (mb_strlen($password) < 8 || mb_strlen($password) > 100) {
                throw ValidationException::withMessages([
                    'file' => "Baris {$rowNumber}: Password harus terdiri dari 8 sampai 100 karakter.",
                ]);
            }

            $allowedRoles = [
                User::ROLE_IT_ADMIN,
                User::ROLE_WALI_KELAS,
                User::ROLE_GURU_PIKET,
                User::ROLE_KEPALA_SEKOLAH,
            ];

            if (!in_array($role, $allowedRoles, true)) {
                throw ValidationException::withMessages([
                    'file' => "Baris {$rowNumber}: Peran tidak valid. Gunakan it_admin, wali_kelas, guru_piket, atau kepala_sekolah.",
                ]);
            }

            // Nama pengguna sekaligus menjadi username.
            if (
                User::where('username', $name)->exists()
                || isset($usedUsernames[$name])
            ) {
                throw ValidationException::withMessages([
                    'file' => "Baris {$rowNumber}: Nama '{$name}' sudah digunakan sebagai username.",
                ]);
            }

            $usedUsernames[$name] = true;

            // Sistem hanya memperbolehkan satu akun Guru Piket bersama.
            if ($role === User::ROLE_GURU_PIKET) {
                if ($guruPiketExists || $guruPiketInFile) {
                    throw ValidationException::withMessages([
                        'file' => "Baris {$rowNumber}: Akun Guru Piket sudah tersedia atau sudah tercantum pada file.",
                    ]);
                }

                $guruPiketInFile = true;
            }

            /*
             * Kolom kelas boleh diisi beberapa kelas.
             * Contoh: 4A; 4B; 5A
             */
            $classIds = [];

            $classNames = array_values(array_unique(array_filter(
                array_map('trim', explode(';', $classText)),
                fn ($className) => $className !== ''
            )));

            if ($role !== User::ROLE_WALI_KELAS && count($classNames) > 0) {
                throw ValidationException::withMessages([
                    'file' => "Baris {$rowNumber}: Kolom Kelas hanya boleh diisi untuk peran wali_kelas.",
                ]);
            }

            if ($role === User::ROLE_WALI_KELAS) {
                foreach ($classNames as $className) {
                    $matches = SchoolClass::where('name', $className)
                        ->where('is_active', true)
                        ->get();

                    if ($matches->count() === 0) {
                        throw ValidationException::withMessages([
                            'file' => "Baris {$rowNumber}: Kelas '{$className}' tidak ditemukan atau sudah tidak aktif.",
                        ]);
                    }

                    if ($matches->count() > 1) {
                        throw ValidationException::withMessages([
                            'file' => "Baris {$rowNumber}: Nama kelas '{$className}' ditemukan di lebih dari satu tahun ajaran. Pastikan nama kelas tidak ambigu.",
                        ]);
                    }

                    $classIds[] = $matches->first()->id;
                }
            }

            $preparedUsers[] = [
                'name' => $name,
                'username' => $name,
                'password' => $password,
                'role' => $role,
                'class_ids' => $classIds,
            ];
        }

        if (count($preparedUsers) === 0) {
            throw ValidationException::withMessages([
                'file' => 'Tidak ditemukan data pengguna yang dapat diimpor.',
            ]);
        }

        /*
         * Tahap kedua:
         * Simpan seluruh akun menggunakan satu transaksi database.
         */
        DB::transaction(function () use ($preparedUsers) {
            foreach ($preparedUsers as $data) {
                $user = User::create([
                    'name' => $data['name'],
                    'username' => $data['username'],
                    'password' => $data['password'],
                    'role' => $data['role'],
                    'is_active' => true,
                ]);

                // Hubungkan kelas hanya untuk akun Wali Kelas.
                if ($user->role === User::ROLE_WALI_KELAS) {
                    $classes = SchoolClass::whereIn(
                        'id',
                        $data['class_ids']
                    )->get();

                    $sync = [];

                    foreach ($classes as $class) {
                        $sync[$class->id] = [
                            'academic_year_id' => $class->academic_year_id,
                        ];
                    }

                    $user->assignedClasses()->sync($sync);
                }
            }
        });

        $this->importedCount = count($preparedUsers);
    }
}