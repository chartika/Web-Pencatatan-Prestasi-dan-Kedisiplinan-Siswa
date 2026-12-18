
<?php

use App\Http\Controllers\AcademicYearController;
use App\Http\Controllers\AchievementController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DisciplineController;
use App\Http\Controllers\PositiveBehaviorController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentHistoryController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Halaman tambah siswa hanya untuk IT Admin dan Wali Kelas
    Route::get('/students/create', [StudentController::class, 'create'])
        ->middleware('role:it_admin,wali_kelas')
        ->name('students.create');

    // Melihat data siswa, termasuk Kepala Sekolah
    Route::middleware('role:it_admin,wali_kelas,siswa_orang_tua,kepala_sekolah')->group(function () {
        Route::get('/students', [StudentController::class, 'index'])
            ->name('students.index');

        Route::get('/students/export', [StudentController::class, 'export'])
            ->name('students.export');

        Route::get('/students/{student}', [StudentController::class, 'show'])
            ->whereNumber('student')
            ->name('students.show');
    });

    // Pengelolaan data siswa
    Route::post('/students/import', [StudentController::class, 'import'])
        ->middleware('role:it_admin')
        ->name('students.import');

    Route::post('/students', [StudentController::class, 'store'])
        ->middleware('role:it_admin,wali_kelas')
        ->name('students.store');

    Route::get('/students/{student}/edit', [StudentController::class, 'edit'])
        ->middleware('role:it_admin,wali_kelas')
        ->name('students.edit');

    Route::put('/students/{student}', [StudentController::class, 'update'])
        ->middleware('role:it_admin,wali_kelas')
        ->name('students.update');

    Route::patch('/students/{student}/archive', [StudentController::class, 'archive'])
        ->middleware('role:it_admin')
        ->name('students.archive');

    Route::delete('/students/{student}', [StudentController::class, 'destroy'])
        ->middleware('role:it_admin')
        ->name('students.destroy');


    // Kedisiplinan: Kepala Sekolah dapat melihat dan mengekspor data
    Route::get('/discipline', [DisciplineController::class, 'index'])
        ->name('discipline.index');

    Route::get('/discipline/export', [DisciplineController::class, 'export'])
        ->name('discipline.export');

    Route::post('/discipline', [DisciplineController::class, 'store'])
        ->middleware('role:it_admin,wali_kelas,guru_piket')
        ->name('discipline.store');

    Route::get('/discipline/{record}/edit', [DisciplineController::class, 'edit'])
        ->middleware('role:it_admin,wali_kelas,guru_piket')
        ->name('discipline.edit');

    Route::put('/discipline/{record}', [DisciplineController::class, 'update'])
        ->middleware('role:it_admin,wali_kelas,guru_piket')
        ->name('discipline.update');

    Route::delete('/discipline/{record}', [DisciplineController::class, 'destroy'])
        ->middleware('role:it_admin')
        ->name('discipline.destroy');


    // Pengelolaan kategori hanya untuk IT Admin dan Wali Kelas
    Route::get('/categories', [CategoryController::class, 'index'])
        ->middleware('role:it_admin,wali_kelas')
        ->name('categories.index');

    Route::post('/categories', [CategoryController::class, 'store'])
        ->middleware('role:it_admin,wali_kelas')
        ->name('categories.store');

    Route::put('/categories/{category}', [CategoryController::class, 'update'])
        ->middleware('role:it_admin')
        ->name('categories.update');

    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
        ->middleware('role:it_admin')
        ->name('categories.destroy');


    // Prestasi: Kepala Sekolah hanya dapat melihat
    Route::get('/achievements', [AchievementController::class, 'index'])
        ->middleware('role:it_admin,wali_kelas,siswa_orang_tua,kepala_sekolah')
        ->name('achievements.index');

    Route::post('/achievements', [AchievementController::class, 'store'])
        ->middleware('role:it_admin')
        ->name('achievements.store');

    Route::get('/achievements/{achievement}/edit', [AchievementController::class, 'edit'])
        ->middleware('role:it_admin')
        ->name('achievements.edit');

    Route::put('/achievements/{achievement}', [AchievementController::class, 'update'])
        ->middleware('role:it_admin')
        ->name('achievements.update');

    Route::delete('/achievements/{achievement}', [AchievementController::class, 'destroy'])
        ->middleware('role:it_admin')
        ->name('achievements.destroy');


    // Perilaku Positif: Kepala Sekolah hanya dapat melihat
    Route::get('/positive-behaviors', [PositiveBehaviorController::class, 'index'])
        ->middleware('role:it_admin,wali_kelas,siswa_orang_tua,kepala_sekolah')
        ->name('positive-behaviors.index');

    Route::post('/positive-behaviors', [PositiveBehaviorController::class, 'store'])
        ->middleware('role:it_admin,wali_kelas')
        ->name('positive-behaviors.store');


    // Riwayat Perkembangan: Kepala Sekolah hanya dapat melihat
    Route::get('/student-history', [StudentHistoryController::class, 'index'])
        ->middleware('role:it_admin,wali_kelas,siswa_orang_tua,kepala_sekolah')
        ->name('student-history.index');


    // Laporan: Kepala Sekolah dapat melihat dan mengunduh PDF
    Route::get('/reports', [ReportController::class, 'index'])
        ->middleware('role:it_admin,wali_kelas,siswa_orang_tua,kepala_sekolah')
        ->name('reports.index');

    Route::get('/reports/classes/{schoolClass}/pdf', [ReportController::class, 'classReport'])
        ->middleware('role:it_admin,wali_kelas,kepala_sekolah')
        ->name('reports.class.pdf');

    Route::get('/reports/students/{student}/pdf', [ReportController::class, 'student'])
        ->middleware('role:it_admin,wali_kelas,siswa_orang_tua,kepala_sekolah')
        ->name('reports.student.pdf');


    // Profil dan kata sandi
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])
        ->name('profile.password');


    // Administrasi IT hanya untuk IT Admin
    Route::middleware('role:it_admin')->group(function () {
        Route::get('/classes', [SchoolClassController::class, 'index'])
            ->name('classes.index');

        Route::post('/classes', [SchoolClassController::class, 'store'])
            ->name('classes.store');

        Route::get('/classes/promote/preview', [SchoolClassController::class, 'promotionPreview'])
            ->name('classes.promote.preview');

        Route::post('/classes/promote', [SchoolClassController::class, 'promote'])
            ->name('classes.promote');

        Route::put('/classes/{schoolClass}', [SchoolClassController::class, 'update'])
            ->name('classes.update');

        Route::delete('/classes/{schoolClass}', [SchoolClassController::class, 'destroy'])
            ->name('classes.destroy');

        // Pengelolaan tahun ajaran hanya untuk IT Admin.
        Route::get('/academic-years', [AcademicYearController::class, 'index'])
            ->name('academic-years.index');

        Route::post('/academic-years', [AcademicYearController::class, 'store'])
            ->name('academic-years.store');

        Route::get('/academic-years/{academicYear}/edit', [AcademicYearController::class, 'edit'])
            ->name('academic-years.edit');

        Route::put('/academic-years/{academicYear}', [AcademicYearController::class, 'update'])
            ->name('academic-years.update');

        Route::patch('/academic-years/{academicYear}/activate', [AcademicYearController::class, 'activate'])
            ->name('academic-years.activate');

        Route::delete('/academic-years/{academicYear}', [AcademicYearController::class, 'destroy'])
            ->name('academic-years.destroy');

        Route::get('/semesters/{semester}/edit', [AcademicYearController::class, 'editSemester'])
            ->name('semesters.edit');

        Route::put('/semesters/{semester}', [AcademicYearController::class, 'updateSemester'])
            ->name('semesters.update');

        Route::delete('/semesters/{semester}', [AcademicYearController::class, 'destroySemester'])
            ->name('semesters.destroy');

        // Pengelolaan semester hanya untuk IT Admin.
        Route::get('/semesters/{semester}/edit', [AcademicYearController::class, 'editSemester'])
            ->name('semesters.edit');

        Route::put('/semesters/{semester}', [AcademicYearController::class, 'updateSemester'])
            ->name('semesters.update');

        Route::delete('/semesters/{semester}', [AcademicYearController::class, 'destroySemester'])
            ->name('semesters.destroy');

        Route::patch('/semesters/{semester}/activate', [AcademicYearController::class, 'activateSemester'])
            ->name('semesters.activate');

        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::post('/users', [UserController::class, 'store'])
            ->name('users.store');

        Route::put('/users/{user}', [UserController::class, 'update'])
            ->name('users.update');

        Route::post('/users/import', [UserController::class, 'import'])
            ->name('users.import');

        Route::delete('/users/{user}', [UserController::class, 'destroy'])
            ->name('users.destroy');

        Route::get('/settings', fn () => view('settings.index'))
            ->name('settings.index');

        Route::get('/audit-logs', [AuditLogController::class, 'index'])
            ->name('audit-logs.index');
    });
});
