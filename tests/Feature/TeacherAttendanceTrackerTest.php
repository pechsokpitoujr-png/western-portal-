<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherAttendanceTrackerTest extends TestCase
{
    use RefreshDatabase;

    private function teacher(string $username): Teacher
    {
        $user = User::create([
            'name' => 'Teacher ' . $username,
            'username' => $username,
            'email' => $username . '@school.test',
            'password' => 'password123',
            'role' => 'teacher',
        ]);

        return Teacher::create([
            'user_id' => $user->id,
            'teacher_code' => strtoupper($username),
        ]);
    }

    private function student(string $code): Student
    {
        $user = User::create([
            'name' => 'Student ' . $code,
            'username' => strtolower($code),
            'email' => strtolower($code) . '@school.test',
            'password' => 'password123',
            'role' => 'student',
        ]);

        return Student::create([
            'user_id' => $user->id,
            'student_code' => $code,
        ]);
    }

    private function classFor(Teacher $teacher): SchoolClass
    {
        return SchoolClass::create([
            'name' => 'Tracker Class',
            'code' => 'TRK01',
            'teacher_id' => $teacher->id,
            'status' => 'Active',
            'color' => '#4361ec',
            'icon' => 'fa-solid fa-book',
            'lessons_total' => 20,
        ]);
    }

    private function mark(SchoolClass $class, Student $student, string $status, int $daysAgo): void
    {
        Attendance::create([
            'school_class_id' => $class->id,
            'student_id' => $student->id,
            'date' => today()->subDays($daysAgo)->toDateString(),
            'status' => $status,
        ]);
    }

    public function test_tracker_shows_student_history_summary_and_watchlist(): void
    {
        $teacher = $this->teacher('trackerteacher');
        $class = $this->classFor($teacher);
        $student = $this->student('S101');
        $class->students()->attach($student);

        $this->mark($class, $student, 'P', 4);
        $this->mark($class, $student, 'P', 3);
        $this->mark($class, $student, 'P', 2);
        $this->mark($class, $student, 'U', 1);

        $this->actingAs($teacher->user)
            ->get(route('teacher.attendance.tracker'))
            ->assertOk()
            ->assertSee('Student S101')
            ->assertSee('Present rate')
            ->assertSee('75%');

        $this->actingAs($teacher->user)
            ->get(route('teacher.attendance.student', ['student' => $student, 'class' => $class->id]))
            ->assertOk()
            ->assertSee('Student S101')
            ->assertSee('Absent')
            ->assertSee('4');

        $this->actingAs($teacher->user)
            ->get(route('teacher.dashboard'))
            ->assertOk()
            ->assertSee('Attendance Watchlist')
            ->assertSee('Student S101');
    }

    public function test_teacher_cannot_open_history_for_a_student_they_do_not_teach(): void
    {
        $owner = $this->teacher('ownerteacher');
        $other = $this->teacher('otherteacher');
        $class = $this->classFor($owner);
        $student = $this->student('S102');
        $class->students()->attach($student);
        $this->mark($class, $student, 'P', 1);

        $this->actingAs($other->user)
            ->get(route('teacher.attendance.student', $student))
            ->assertForbidden();
    }
}
