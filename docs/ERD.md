# ERD — Sistem Informasi Kesiswaan SDIT Utsman Bin Affan

Diagram berikut merepresentasikan relasi utama pada migrasi PostgreSQL.

```mermaid
erDiagram
    ACADEMIC_YEARS ||--o{ SEMESTERS : memiliki
    ACADEMIC_YEARS ||--o{ SCHOOL_CLASSES : menaungi
    SCHOOL_CLASSES ||--o{ STUDENTS : kelas_saat_ini
    USERS ||--o{ CLASS_USER : ditugaskan
    SCHOOL_CLASSES ||--o{ CLASS_USER : memiliki_wali
    ACADEMIC_YEARS ||--o{ CLASS_USER : penugasan_tahun
    STUDENTS ||--o| USERS : akun_siswa_orangtua
    STUDENTS ||--o{ STUDENT_ENROLLMENTS : riwayat_kelas
    SCHOOL_CLASSES ||--o{ STUDENT_ENROLLMENTS : kelas
    ACADEMIC_YEARS ||--o{ STUDENT_ENROLLMENTS : tahun_ajaran
    SEMESTERS o|--o{ STUDENT_ENROLLMENTS : semester
    STUDENTS ||--o{ DISCIPLINE_RECORDS : catatan_kedisiplinan
    USERS ||--o{ DISCIPLINE_RECORDS : pencatat
    CATEGORIES o|--o{ DISCIPLINE_RECORDS : kategori
    USERS ||--o{ CATEGORIES : pembuat
    ACHIEVEMENTS ||--o{ ACHIEVEMENT_STUDENT : anggota
    STUDENTS ||--o{ ACHIEVEMENT_STUDENT : prestasi
    CATEGORIES o|--o{ ACHIEVEMENTS : kategori
    USERS ||--o{ ACHIEVEMENTS : pencatat
    STUDENTS ||--o{ POSITIVE_BEHAVIORS : catatan_positif
    CATEGORIES o|--o{ POSITIVE_BEHAVIORS : kategori
    USERS ||--o{ POSITIVE_BEHAVIORS : pencatat
    USERS o|--o{ AUDIT_LOGS : aktivitas

    ACADEMIC_YEARS {
        bigint id PK
        string name
        date start_date
        date end_date
        boolean is_active
    }
    SEMESTERS {
        bigint id PK
        bigint academic_year_id FK
        string name
        boolean is_active
    }
    SCHOOL_CLASSES {
        bigint id PK
        bigint academic_year_id FK
        string name
        integer grade_level
        boolean is_active
    }
    STUDENTS {
        bigint id PK
        string nisn UK
        string nis UK
        string gender
        string name
        bigint class_id FK
        boolean is_active
    }
    USERS {
        bigint id PK
        string username UK
        string password
        string role
        bigint student_id FK
        boolean is_active
    }
    CLASS_USER {
        bigint id PK
        bigint user_id FK
        bigint school_class_id FK
        bigint academic_year_id FK
    }
    STUDENT_ENROLLMENTS {
        bigint id PK
        bigint student_id FK
        bigint school_class_id FK
        bigint academic_year_id FK
        bigint semester_id FK
        date start_date
        date end_date
    }
    CATEGORIES {
        bigint id PK
        string name
        string type
        bigint created_by FK
        boolean is_active
    }
    DISCIPLINE_RECORDS {
        bigint id PK
        bigint student_id FK
        bigint category_id FK
        bigint recorded_by FK
        datetime incident_date
        string severity
        text description
        string status
    }
    ACHIEVEMENTS {
        bigint id PK
        string field
        bigint category_id FK
        string competition_name
        string level
        string award
        date achievement_date
        string organizer
        string proof_path
        bigint recorded_by FK
    }
    ACHIEVEMENT_STUDENT {
        bigint id PK
        bigint achievement_id FK
        bigint student_id FK
    }
    POSITIVE_BEHAVIORS {
        bigint id PK
        bigint student_id FK
        bigint category_id FK
        bigint recorded_by FK
        date behavior_date
        text description
    }
    AUDIT_LOGS {
        bigint id PK
        bigint user_id FK
        string action
        string module
        text description
    }
```

## Catatan desain

- `users.student_id` menghubungkan satu akun Siswa/Orang Tua dengan satu siswa. Username dan kata sandi awal dibuat menggunakan NISN.
- `class_user` membuat satu akun Wali Kelas dapat ditautkan ke beberapa kelas, atau satu akun per wali dapat diberi satu kelas masing-masing. Skema final tetap menunggu hasil uji sekolah.
- `student_enrollments` menyimpan riwayat penempatan kelas per tahun ajaran; perubahan kelas tidak hanya mengubah data siswa saat ini.
- `achievement_student` adalah tabel penghubung many-to-many agar satu prestasi kelompok tercatat sekali dan dapat dikaitkan dengan beberapa siswa.
- `categories.type` mendukung `discipline`, `achievement`, dan `student_note`. Kategori berlaku global.
- Catatan kedisiplinan menyimpan `recorded_by` dan `incident_date` secara otomatis dari sesi dan waktu server.
- Bukti prestasi disimpan pada disk lokal Laravel; kolom `proof_path` hanya menyimpan jalur berkas.
