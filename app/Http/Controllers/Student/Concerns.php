<?php

namespace App\Http\Controllers\Student;

use App\Models\SchoolClass;
use App\Models\Student;

trait Concerns
{
    protected function student(): Student
    {
        $student = auth()->user()->student;
        abort_if(!$student, 403, 'No student profile is linked to this account.');

        return $student;
    }

    /** A student may only open classes they are enrolled in. */
    protected function enrolledClass(int|string $id): SchoolClass
    {
        return $this->student()->activeClasses()->with(['teacher.user', 'room'])->findOrFail($id);
    }
}
