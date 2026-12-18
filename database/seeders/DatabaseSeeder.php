<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminUsername = trim((string) env('APP_ADMIN_USERNAME', ''));
        $adminPassword = (string) env('APP_ADMIN_PASSWORD', '');

        if ($adminUsername !== '' && $adminPassword !== '') {
            User::updateOrCreate(
                ['username' => $adminUsername],
                [
                    'name' => env('APP_ADMIN_NAME', 'Administrator IT'),
                    'password' => $adminPassword,
                    'role' => User::ROLE_IT_ADMIN,
                    'is_active' => true,
                ]
            );
            $this->command?->info('Akun IT Admin berhasil disiapkan.');
        } else {
            $this->command?->warn('Akun IT Admin tidak dibuat. Isi APP_ADMIN_USERNAME dan APP_ADMIN_PASSWORD pada .env sebelum menjalankan db:seed.');
        }

        $piketUsername = trim((string) env('PIKET_USERNAME', ''));
        $piketPassword = (string) env('PIKET_PASSWORD', '');

        if ($piketUsername !== '' && $piketPassword !== '') {
            User::firstOrCreate(
                ['role' => User::ROLE_GURU_PIKET],
                [
                    'name' => 'Akun Bersama Guru Piket',
                    'username' => $piketUsername,
                    'password' => $piketPassword,
                    'is_active' => true,
                ]
            );
            $this->command?->info('Akun bersama Guru Piket berhasil disiapkan.');
        } else {
            $this->command?->warn('Akun Guru Piket belum disiapkan. Isi PIKET_USERNAME dan PIKET_PASSWORD bila akun akan dibuat lewat seeder.');
        }
    }
}
