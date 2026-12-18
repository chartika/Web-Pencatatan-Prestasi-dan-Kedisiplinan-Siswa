<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with('schoolClass')->where('is_active', true)->orderBy('name');
        $classes = collect();

        if ($request->user()->role === User::ROLE_STUDENT_PARENT) {
            $query->whereKey($request->user()->student_id);
        } elseif ($request->user()->role === User::ROLE_WALI_KELAS) {
            $classIds = $request->user()->assignedClasses()->pluck('school_classes.id');
            $query->whereIn('class_id', $classIds);
            $classes = SchoolClass::withCount('students')->whereIn('id', $classIds)->get();
        } elseif (
            $request->user()->isAdmin()
            || $request->user()->isPrincipal()
        ) {
            $classes = SchoolClass::withCount('students')
                ->where('is_active', true)
                ->get();
        }

        return view('reports.index', [
            'students' => $query->paginate(15)->withQueryString(),
            'classes' => $classes,
        ]);
    }

    public function student(Request $request, Student $student)
    {
        abort_unless($request->user()->canViewStudent($student), 403);
        $student->load([
            'schoolClass',
            'disciplineRecords.category',
            'positiveBehaviors.category',
            'achievements.category',
            'enrollments.schoolClass',
            'enrollments.academicYear',
        ]);

        return Pdf::loadView('reports.student-pdf', compact('student'))
            ->setPaper('a4', 'portrait')
            ->download('laporan-perkembangan-'.$student->nis.'.pdf');
    }

    public function classReport(Request $request, SchoolClass $schoolClass)
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $user->isPrincipal() || ($user->role === User::ROLE_WALI_KELAS && $user->canAccessClass((int) $schoolClass->id)), 403);

        $schoolClass->load(['academicYear', 'students' => function ($query) {
            $query->where('is_active', true)->with([
                'disciplineRecords.category',
                'achievements.category',
                'positiveBehaviors.category',
            ])->orderBy('name');
        }]);

        return Pdf::loadView('reports.class-pdf', compact('schoolClass'))
            ->setPaper('a4', 'landscape')
            ->download('rekap-kelas-'.$schoolClass->name.'.pdf');
    }
}
