<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;

class ClassController extends Controller
{
    use Concerns;

    public function index()
    {
        return view('teacher.classes', [
            'classes' => $this->teacher()->activeClasses()->with(['major', 'room', 'subject'])->withCount('students')->orderBy('name')->get(),
        ]);
    }
}
