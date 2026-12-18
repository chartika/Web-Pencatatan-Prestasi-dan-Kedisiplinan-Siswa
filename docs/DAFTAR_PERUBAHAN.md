# Daftar Perubahan Berdasarkan Notulensi

| Area | Implementasi pada paket ini | Status / catatan |
|---|---|---|
| Teknologi | Migrasi ke Laravel 13, PHP, Blade, HTML, CSS, Vanilla JavaScript, dan PostgreSQL lokal. | Tidak memakai Supabase, MySQL/MariaDB, phpMyAdmin, Next.js, React, atau TypeScript sebagai frontend akhir. |
| Identitas | Menggunakan identitas teks SEKOLAH UTSMAN dan SDIT Utsman Bin Affan Surabaya. | Logo asli belum bisa diverifikasi dari ZIP yang dapat dibaca pada sesi ini; tanda visual sementara dipakai. |
| Dashboard | Dashboard tunggal dengan menu yang ditentukan peran; ringkasan kedisiplinan berbentuk grafik/statistik tidak ditampilkan. | Bagian lain yang masih relevan dipertahankan sebagai ringkasan/aktivitas. |
| Data siswa | NISN, NIS, JK, nama, kelas; CRUD sesuai penugasan; akun Siswa/Orang Tua dibuat terkait siswa. | IT Admin mempunyai aksi arsip dan hapus; Wali Kelas hanya mengelola kelas tugasnya. |
| Aktor | Hanya IT Admin, Wali Kelas, Guru Piket, dan Siswa/Orang Tua. | Guru mata pelajaran tidak dibuat sebagai role. |
| Akun Wali Kelas | Penugasan kelas menggunakan relasi many-to-many. | Bisa satu akun untuk beberapa kelas atau akun terpisah; belum mengunci salah satunya. |
| Akun Guru Piket | Seeder mendukung satu akun bersama Guru Piket. | Username dan kata sandi ditentukan oleh sekolah melalui `.env`. |
| Akun Siswa/Orang Tua | Username dan password awal memakai NISN dan akun ditautkan ke `student_id`. | Penggantian password wajib saat login pertama belum diputuskan, sehingga tidak dipaksakan. |
| Kedisiplinan | Input oleh Wali Kelas/Guru Piket/IT Admin; waktu dan pembuat otomatis; edit oleh pembuat; hapus hanya IT Admin. | Statistik/grafik tidak ditampilkan pada halaman kedisiplinan. |
| Kategori | Kategori global untuk pelanggaran/perilaku, prestasi, dan catatan/penilaian; Wali dan IT dapat menambah. | Aktivasi/nonaktivasi kategori oleh IT Admin. |
| Prestasi | Akademik/nonakademik; lima tingkat; kompetisi, gelar, tanggal, penyelenggara, bukti; prestasi individu dan tim. | Satu rekaman dapat dihubungkan dengan beberapa siswa. CRUD sementara IT Admin karena kewenangan input selain IT belum ditegaskan. |
| Target prestasi | Tidak membuat mekanisme baru. | Menunggu keputusan pihak sekolah. |
| Perilaku positif | Fitur catatan positif tetap tersedia dan terhubung ke kategori catatan/penilaian. | Mempertahankan fitur yang sudah ada dan tidak bertentangan. |
| Riwayat dan laporan | Riwayat penempatan kelas, laporan PDF individu dan kelas, serta audit log disediakan. | Akses dibatasi menurut role/kelas/siswa. |
| Mobile Web | CSS responsif, navigasi drawer pada layar kecil, tabel dengan scroll horizontal, form satu kolom pada ponsel. | Perlu uji pada perangkat dan browser target sekolah. |


## Fitur lama yang belum bisa dipastikan dari berkas sumber yang terbaca

Daftar fitur pada README sumber yang sempat terbaca menyebut sorotan Tahfidz pada dashboard dan delapan kategori perilaku positif. Karena arsip ZIP terpotong saat pemeriksaan ulang, definisi field, struktur data, nama delapan kategori, komponen interaksi, serta aset untuk bagian tersebut tidak dapat diambil kembali. Bagian-bagian ini belum diklaim selesai dimigrasikan. Diperlukan ZIP sumber yang utuh untuk menyalin perilaku aslinya tanpa menebak atau membuat struktur baru.

Kesamaan pixel seluruh halaman, logo/gambar asli, preview profil dalam modal, serta tata letak laporan PDF dengan kop dan tanda tangan juga belum dapat diverifikasi terhadap seluruh kode sumber.
