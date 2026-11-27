<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    use Concerns;

    public function index(Request $request)
    {
        $q = mb_strtolower(trim((string) $request->query('q')));

        $classes = $this->teacher()->activeClasses()->with('students.user')->orderBy('name')->get();

        $rows = collect();
        foreach ($classes as $class) {
            foreach ($class->students as $s) {
                $rows->push(['student' => $s, 'class' => $class]);
            }
        }

        if ($q !== '') {
            $rows = $rows->filter(fn ($r) => str_contains(mb_strtolower($r['student']->name . ' ' . $r['student']->student_code . ' ' . $r['class']->name), $q));
        }

        return view('teacher.students', ['rows' => $rows->values(), 'q' => $q]);
    }
}
