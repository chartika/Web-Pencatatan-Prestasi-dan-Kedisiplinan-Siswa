# Sistem Informasi Kesiswaan — SDIT Utsman Bin Affan Surabaya

Versi migrasi backend dan frontend Laravel untuk proyek Sistem Informasi Kesiswaan SDIT Utsman Bin Affan Surabaya. Identitas aplikasi tetap menggunakan **SEKOLAH UTSMAN**. Proyek ini menggunakan Laravel, PHP, Blade, HTML, CSS, Vanilla JavaScript, dan PostgreSQL lokal.

> **Catatan penting:** ZIP sumber yang diterima pada sesi ini terbaca sebagian saat pemeriksaan ulang. Struktur route dan ringkasan fiturnya sempat terbaca, tetapi seluruh aset/markup halaman tidak dapat diekstrak ulang untuk perbandingan visual pixel-by-pixel. UI pada paket ini mengikuti palet, tata letak sidebar/header, tipografi, dan pola komponen yang teridentifikasi; pemeriksaan kesamaan visual seluruh halaman masih perlu dilakukan dengan ZIP sumber yang utuh. Sorotan Tahfidz dan delapan kategori perilaku positif yang disebut di ringkasan README sumber juga belum dapat dimigrasikan persis tanpa definisi data/komponen aslinya.

## Teknologi

- Laravel 13 + PHP 8.3+ (termasuk Tinker 3 dan Laravel Excel 4)
- HTML, CSS, Laravel Blade, Vanilla JavaScript
- PostgreSQL lokal
- Laragon untuk lingkungan pengembangan
- pgAdmin atau DBeaver untuk pengelolaan database
- Laravel Excel untuk impor/ekspor spreadsheet
- Laravel DomPDF untuk laporan PDF

Tidak ada penggunaan Supabase, Supabase Auth/Storage/API, MySQL/MariaDB, phpMyAdmin, Next.js, React, atau TypeScript pada versi akhir ini.

## Peran pengguna

Sistem hanya mengizinkan empat peran berikut:

| Peran | Hak akses utama |
|---|---|
| IT Admin | Pengelolaan penuh data siswa, kedisiplinan, prestasi, kategori, kelas, tahun ajaran, pengguna, dan audit log. |
| Wali Kelas | Mengelola data siswa pada kelas yang ditugaskan, mengisi catatan kedisiplinan, mengedit catatan yang dibuat sendiri, menambah kategori global, dan mengelola catatan perilaku positif. |
| Guru Piket | Menggunakan akun bersama, mengakses menu kedisiplinan, mengisi catatan untuk siswa aktif, dan hanya mengedit catatan yang dibuat sendiri. Tidak dapat menghapus catatan atau membuka modul profil/riwayat siswa. |
| Siswa/Orang Tua | Read-only untuk data siswa yang terhubung dengan akun. Username dan kata sandi awal menggunakan NISN. |

Pengamanan dilakukan di backend melalui middleware, pemeriksaan pemilik catatan, serta pembatasan data berdasarkan kelas atau siswa terkait. Menyembunyikan tombol di halaman bukan satu-satunya lapisan pengamanan.

## Keputusan yang masih terbuka

1. **Skema akun Wali Kelas:** belum dikunci. Satu akun dapat ditautkan ke banyak kelas atau akun berbeda dapat ditautkan ke kelas masing-masing. Penugasan kelas disimpan pada tabel penghubung sehingga kedua alternatif dapat diuji.
2. **Target prestasi:** tidak dibuatkan alur/fitur baru karena mekanismenya belum diputuskan.
3. **Kebijakan penggantian kata sandi awal NISN:** belum diwajibkan otomatis. Fitur ubah kata sandi tersedia di halaman Profil, tetapi aturan wajib ganti saat login pertama menunggu keputusan sekolah.
4. **Kewenangan input prestasi:** notulensi tidak menetapkan secara eksplisit aktor selain IT Admin yang memiliki akses penuh. Untuk menghindari pemberian hak akses yang belum disepakati, CRUD prestasi pada tahap ini dibatasi untuk IT Admin; akun lain yang memiliki cakupan siswa dapat melihat data secara read-only.

## Persiapan Laragon dan PostgreSQL

1. Jalankan Laragon dan pastikan PHP 8.3 atau lebih baru aktif.
2. Aktifkan ekstensi PHP yang dibutuhkan Laravel dan paket terkait, termasuk `pdo_pgsql`, `pgsql`, `fileinfo`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `curl`, `dom`, `filter`, `hash`, `session`, `pcre`, `zip`, `gd`, `iconv`, `simplexml`, `xmlreader`, dan `zlib`.
3. Pastikan layanan PostgreSQL berjalan pada port `5432`.
4. Buat database baru bernama `sdit_utsman` melalui pgAdmin atau DBeaver.
5. Jangan membuka database ini melalui phpMyAdmin karena database yang digunakan adalah PostgreSQL.

## Instalasi

Buka Terminal/PowerShell pada folder proyek. Salin `.env.example` menjadi `.env` terlebih dahulu:

```powershell
copy .env.example .env
```

Pasang dependensi Laravel:

```bash
composer install
```

Sesuaikan konfigurasi berikut dengan PostgreSQL lokal Anda:

```env
APP_NAME="SEKOLAH UTSMAN"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=sdit_utsman
DB_USERNAME=postgres
DB_PASSWORD=
```

Isi username dan password sesuai konfigurasi PostgreSQL di komputer masing-masing. Jangan memakai kredensial contoh dari dokumentasi sebagai kredensial produksi.

Tentukan akun awal IT Admin di `.env` sebelum menjalankan seeder:

```env
APP_ADMIN_NAME="Administrator IT"
APP_ADMIN_USERNAME=admin_it
APP_ADMIN_PASSWORD=ganti_dengan_password_yang_kuat
```

Untuk menyiapkan satu akun bersama Guru Piket, isi juga:

```env
PIKET_USERNAME=guru_piket
PIKET_PASSWORD=ganti_dengan_password_yang_kuat
```

Kemudian jalankan:

```bash
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
php artisan optimize:clear
```

Bila ingin menjalankan server development Laravel:

```bash
php artisan serve
```

Buka `http://127.0.0.1:8000`.

### Menjalankan melalui Laragon

Letakkan folder proyek di dalam direktori `C:\laragon\www`. Aktifkan Auto Virtual Hosts di Laragon, lalu akses nama virtual host sesuai nama folder proyek (contoh `http://sdit-utsman.test`). Ubah `APP_URL` pada `.env` menjadi `http://sdit-utsman.test`. Pastikan document root diarahkan ke folder `public`, bukan ke root proyek. Jika virtual host belum dibuat otomatis, buat virtual host manual dengan document root ke `C:\laragon\www\SDIT_UTSMAN_Laravel\public`.

## Menjalankan ulang setelah perubahan

```bash
php artisan migrate
php artisan storage:link
php artisan optimize:clear
```

Jika mengubah file CSS, muat ulang browser. CSS proyek berada di `public/css/app.css` dan tidak memerlukan server Node.js.

## Format impor data siswa

Impor tersedia untuk IT Admin. File Excel/CSV harus memiliki baris judul dengan kolom:

| NISN | NIS | JK | Nama | Kelas |
|---|---|---|---|---|
| 1234567890 | 1001 | P | Nama Siswa | 4A |

Nilai `JK` adalah `L` atau `P`. Nilai `Kelas` harus cocok dengan nama kelas aktif yang sudah terdaftar. NISN dan NIS harus unik. Impor dibatalkan seluruhnya jika menemukan baris yang tidak valid agar tidak menyimpan data setengah jalan.

## Bukti prestasi

Bukti prestasi disimpan pada local storage Laravel (`storage/app/public/prestasi`) dan diakses melalui symbolic link `public/storage`. Format yang didukung PDF, JPG, dan PNG hingga 10 MB per file.

## Struktur folder utama

```text
app/
  Exports/                 Ekspor Excel
  Http/
    Controllers/           Pengendali halaman dan proses data
    Middleware/            Pemeriksaan peran pengguna
  Imports/                 Impor Excel
  Models/                  Model Eloquent dan relasi database
  Providers/               Konfigurasi layanan aplikasi
  Support/                 Utilitas audit log
bootstrap/                  Bootstrap Laravel
config/                     Konfigurasi aplikasi dan PostgreSQL
database/
  migrations/               Struktur tabel dan relasi PostgreSQL
  seeders/                  Pembuatan akun awal dari variabel .env
lang/id/                    Pesan validasi Bahasa Indonesia
public/
  css/                      CSS aplikasi
  index.php                 Front controller
  .htaccess                 Aturan rewrite URL untuk Apache/Laragon
resources/views/
  layouts/                  Layout utama
  partials/                 Sidebar, header, pesan, judul halaman
  auth/                     Halaman login
  students/                 Data dan profil siswa
  discipline/               Kedisiplinan
  achievements/             Prestasi
  positive-behaviors/       Perilaku positif
  student-history/          Riwayat siswa
  reports/                  Laporan PDF
  classes/                  Manajemen kelas
  academic-years/           Tahun ajaran dan semester
  users/                    Manajemen akun
  categories/               Kategori global
  settings/                 Pengaturan sistem
  audit-logs/               Audit aktivitas
routes/                     Definisi URL aplikasi
docs/                       ERD, daftar perubahan, dan hasil pengujian
storage/                    Penyimpanan file dan log lokal
tests/                      Pengujian otomatis
```

## Dokumen pendukung

- `docs/ERD.md` — ERD dan penjelasan relasi tabel PostgreSQL.
- `docs/DAFTAR_PERUBAHAN.md` — pemetaan revisi terhadap poin notulensi.
- `docs/HASIL_PENGUJIAN.md` — hasil pemeriksaan yang sudah dan belum dapat dijalankan.

## Fitur yang diimplementasikan

- Login berbasis username dan kata sandi dengan session Laravel.
- Empat role yang ditetapkan notulensi.
- Pembatasan data siswa berdasarkan akun siswa/orang tua dan kelas Wali Kelas.
- CRUD data siswa dengan NISN, NIS, jenis kelamin, nama, kelas; akun siswa/orang tua dibuat otomatis menggunakan NISN.
- Impor/ekspor data siswa Excel dan ekspor catatan kedisiplinan Excel.
- Pencatatan kedisiplinan; penginput dan waktu tersimpan otomatis; edit catatan milik sendiri; penghapusan hanya oleh IT Admin; ekspor Excel.
- Kategori global untuk perilaku/pelanggaran, prestasi, dan catatan/penilaian.
- Prestasi Akademik/Nonakademik, lima tingkat kompetisi, bukti lokal, dan relasi banyak siswa dalam satu prestasi kelompok.
- Catatan perilaku positif.
- Riwayat kelas dan aktivitas siswa.
- Laporan PDF individu dan rekap kelas.
- Manajemen kelas, akun, tahun ajaran, semester, dan audit log.
- Tampilan responsif untuk desktop dan perangkat mobile.

## Pengujian dan batasan

Paket ini telah disusun sebagai source project Laravel dengan migrasi, model, controller, route, dan Blade. Pemeriksaan sintaks PHP dilakukan terhadap berkas PHP yang tersedia dalam lingkungan pembuatan. **Migrasi PostgreSQL, autentikasi browser, impor/ekspor Excel, PDF, dan pengujian pada ukuran layar Laragon belum dapat dinyatakan lulus** karena dependensi Composer dan database PostgreSQL pada lingkungan lokal pengguna tidak tersedia di sesi pembuatan ini.

Sebelum dipakai di sekolah, lakukan uji login empat peran, akses langsung URL tanpa izin, pembatasan kelas Wali Kelas, satu akun Guru Piket, pengeditan catatan milik sendiri, akun NISN siswa/orang tua, impor/ekspor, relasi prestasi tim, dan bukti unggahan. Perbandingan visual pixel-by-pixel juga masih perlu dilakukan menggunakan ZIP sumber yang utuh.
