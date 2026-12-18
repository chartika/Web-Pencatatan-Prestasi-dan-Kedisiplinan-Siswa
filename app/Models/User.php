<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_IT_ADMIN = 'it_admin';
    public const ROLE_WALI_KELAS = 'wali_kelas';
    public const ROLE_GURU_PIKET = 'guru_piket';
    public const ROLE_STUDENT_PARENT = 'siswa_orang_tua';
    public const ROLE_KEPALA_SEKOLAH = 'kepala_sekolah';

    protected $fillable = [
        'name', 'username', 'email', 'password', 'role',
        'student_id', 'is_active', 'must_change_password',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'must_change_password' => 'boolean',
            'email_verified_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function assignedClasses(): BelongsToMany
    {
        return $this->belongsToMany(SchoolClass::class, 'class_user')
            ->withPivot('academic_year_id')
            ->withTimestamps();
    }

    public function disciplineRecords(): HasMany
    {
        return $this->hasMany(DisciplineRecord::class, 'recorded_by');
    }

    public function createdCategories(): HasMany
    {
        return $this->hasMany(Category::class, 'created_by');
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_IT_ADMIN;
    }

    public function isHomeroomTeacher(): bool
    {
        return $this->role === self::ROLE_WALI_KELAS;
    }

    public function isPrincipal(): bool
    {
        return $this->role === self::ROLE_KEPALA_SEKOLAH;
    }

    public function canAccessClass(int $classId): bool
    {
        return $this->isAdmin()
            || ($this->isHomeroomTeacher()
                && $this->assignedClasses()->where('school_classes.id', $classId)->exists());
    }

    public function canViewStudent(Student $student): bool
    {
        if ($this->isAdmin() || $this->isPrincipal()) {
            return true;
        }

        if ($this->role === self::ROLE_STUDENT_PARENT) {
            return (int) $this->student_id === (int) $student->id;
        }

        if ($this->isHomeroomTeacher()) {
            return $student->class_id && $this->canAccessClass((int) $student->class_id);
        }

        return false;
    }

    public function displayRole(): string
    {
        return [
            self::ROLE_IT_ADMIN => 'IT Admin',
            self::ROLE_WALI_KELAS => 'Wali Kelas',
            self::ROLE_GURU_PIKET => 'Guru Piket',
            self::ROLE_STUDENT_PARENT => 'Siswa/Orang Tua',
            self::ROLE_KEPALA_SEKOLAH => 'Kepala Sekolah',
        ][$this->role] ?? 'Pengguna';
    }
}
