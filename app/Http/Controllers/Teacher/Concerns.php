<?php

namespace App\Http\Controllers\Teacher;

use App\Models\SchoolClass;
use App\Models\Teacher;

/** Shared helpers for the teacher controllers. */
trait Concerns
{
    protected function teacher(): Teacher
    {
        $teacher = auth()->user()->teacher;
        abort_if(!$teacher, 403, 'No teacher profile is linked to this account.');

        return $teacher;
    }

    protected function ownClass(SchoolClass $class): SchoolClass
    {
        abort_unless($class->teacher_id == $this->teacher()->id, 403);
        abort_unless($class->status === 'Active', 404, 'This class is not active yet.');

        return $class;
    }
}
