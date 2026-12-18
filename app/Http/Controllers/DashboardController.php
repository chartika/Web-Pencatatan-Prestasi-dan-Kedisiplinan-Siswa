<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\DisciplineRecord;
use App\Models\PositiveBehavior;
use App\Models\Student;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $students = Student::query()->where('is_active', true);

        if ($user->role === 'siswa_orang_tua') {
            $students->whereKey($user->student_id);
        } elseif ($user->role === 'wali_kelas') {
            $students->whereIn('class_id', $user->assignedClasses()->pluck('school_classes.id'));
        }

        $studentIds = (clone $students)->pluck('id');
        $isPiket = $user->role === 'guru_piket';
        $recentDiscipline = DisciplineRecord::with(['student', 'category', 'recorder'])
            ->whereIn('student_id', $studentIds)
            ->latest('incident_date')->limit(6)->get();
        $recentAchievements = $isPiket ? collect() : Achievement::with('students')
            ->whereHas('students', fn ($q) => $q->whereIn('students.id', $studentIds))
            ->latest('achievement_date')->limit(5)->get();

        return view('dashboard.index', [
            'totalStudents' => (clone $students)->count(),
            'totalAchievements' => $isPiket ? 0 : Achievement::whereHas('students', fn ($q) => $q->whereIn('students.id', $studentIds))->count(),
            'totalPositive' => $isPiket ? 0 : PositiveBehavior::whereIn('student_id', $studentIds)->count(),
            'isPiket' => $isPiket,
            'recentDiscipline' => $recentDiscipline,
            'recentAchievements' => $recentAchievements,
        ]);
    }
}
