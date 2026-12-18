<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;

class StudentHistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with([
            'schoolClass',
            'enrollments.schoolClass',
            'enrollments.academicYear',
            'enrollments.semester',
            'disciplineRecords.category',
            'achievements.category',
            'positiveBehaviors.category',
        ])->orderBy('name');

        if ($request->user()->role === User::ROLE_STUDENT_PARENT) {
            $query->whereKey($request->user()->student_id);
        } elseif ($request->user()->role === User::ROLE_WALI_KELAS) {
            $query->whereIn('class_id', $request->user()->assignedClasses()->pluck('school_classes.id'));
        }

        return view('student-history.index', [
            'students' => $query->paginate(15)->withQueryString(),
        ]);
    }
}
