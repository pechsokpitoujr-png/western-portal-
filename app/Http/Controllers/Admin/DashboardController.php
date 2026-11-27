<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'counts' => [
                'teachers' => Teacher::count(),
                'students' => Student::count(),
                'classes' => SchoolClass::count(),
                'subjects' => Subject::count(),
            ],
            'teachers' => Teacher::with('user')->latest('id')->take(5)->get(),
            'students' => Student::with(['user', 'major'])->latest('id')->take(5)->get(),
        ]);
    }
}
