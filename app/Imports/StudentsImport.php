<?php

namespace App\Imports;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentsImport implements ToCollection, WithHeadingRow
{
    private int $importedCount = 0;
    private int $skippedDuplicateCount = 0;

    public function __construct(private User $importer)
    {
    }

    /**
     * Mengambil jumlah siswa yang berhasil diimpor.
     */
    public function importedCount(): int
    {
        return $this->importedCount;
    }

    /**
     * Mengambil jumlah siswa yang dilewati karena duplikat.
     */
    public function skippedDuplicateCount(): int
    {
        return $this->skippedDuplicateCount;
    }

    /**
     * Membersihkan nilai dari Excel.
     * Menghapus spasi dan tanda petik satu di awal data.
     */
    private function cleanCell($value): string
    {
        $value = trim((string) ($value ?? ''));

        return ltrim($value, "'");
    }

    public function collection(Collection $rows): void
    {
        $this->importedCount = 0;
        $this->skippedDuplicateCount = 0;

        DB::transaction(function () use ($rows) {

            foreach ($rows as $index => $row) {
                $rowNumber = $index + 2;

                $nisn = $this->cleanCell($row['nisn'] ?? '');
                $nis = $this->cleanCell($row['nis'] ?? '');
                $name = $this->cleanCell($row['nama'] ?? '');
                $className = $this->cleanCell($row['kelas'] ?? '');

                // Lewati baris yang kosong atau tidak lengkap.
                if (
                    blank($nisn)
                    || blank($nis)
                    || blank($name)
                ) {
                    continue;
                }

                /*
                 * Periksa apakah NISN, NIS, atau username
                 * sudah digunakan oleh data yang terdaftar.
                 */
                $studentExists = Student::where(function ($query) use ($nisn, $nis) {
                    $query->where('nisn', $nisn)
                        ->orWhere('nis', $nis);
                })->exists();

                $userExists = User::where('username', $nisn)->exists();

                // Jika sudah terdaftar, lewati baris ini.
                if ($studentExists || $userExists) {
                    $this->skippedDuplicateCount++;
                    continue;
                }

                // Periksa kelas siswa.
                $class = SchoolClass::where('name', $className)
                    ->where('is_active', true)
                    ->first();

                if (!$class) {
                    throw ValidationException::withMessages([
                        'file' => "Kelas pada baris {$rowNumber} tidak ditemukan. Pastikan kolom Kelas berisi nama kelas yang aktif.",
                    ]);
                }

                // Periksa jenis kelamin.
                $gender = strtoupper(
                    $this->cleanCell($row['jk'] ?? '')
                );

                if (!in_array($gender, ['L', 'P'], true)) {
                    throw ValidationException::withMessages([
                        'file' => "Kolom JK pada baris {$rowNumber} harus berisi L atau P.",
                    ]);
                }

                // Buat data siswa.
                $student = Student::create([
                    'nisn' => $nisn,
                    'nis' => $nis,
                    'gender' => $gender,
                    'name' => $name,
                    'class_id' => $class->id,
                    'is_active' => true,
                ]);

                // Buat akun Siswa/Orang Tua otomatis menggunakan NISN.
                User::create([
                    'name' => $student->name,
                    'username' => $student->nisn,
                    'password' => $student->nisn,
                    'role' => User::ROLE_STUDENT_PARENT,
                    'student_id' => $student->id,
                    'is_active' => true,
                ]);

                // Buat riwayat enrollment siswa.
                StudentEnrollment::firstOrCreate(
                    [
                        'student_id' => $student->id,
                        'academic_year_id' => $class->academic_year_id,
                    ],
                    [
                        'school_class_id' => $class->id,
                        'start_date' => now()->toDateString(),
                    ]
                );

                $this->importedCount++;
            }
        });
    }
}