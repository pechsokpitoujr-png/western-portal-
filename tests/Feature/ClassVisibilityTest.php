<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClassVisibilityTest extends TestCase
{
    use RefreshDatabase;

    private function makeTeacher(string $username): Teacher
    {
        $user = User::create([
            'name' => 'Teacher One',
            'username' => $username,
            'email' => $username . '@school.test',
            'password' => 'password123',
            'role' => 'teacher',
        ]);

        return Teacher::create([
            'user_id' => $user->id,
            'teacher_code' => strtoupper($username),
            'department' => 'Computer Science',
        ]);
    }

    private function makeStudent(string $username): Student
    {
        $user = User::create([
            'name' => 'Student One',
            'username' => $username,
            'email' => $username . '@school.test',
            'password' => 'password123',
            'role' => 'student',
        ]);

        return Student::create([
            'user_id' => $user->id,
            'student_code' => strtoupper($username),
        ]);
    }

    private function makeClass(Teacher $teacher, string $status): SchoolClass
    {
        return SchoolClass::create([
            'name' => 'Hidden Class',
            'code' => 'VIS-' . strtolower($status),
            'teacher_id' => $teacher->id,
            'status' => $status,
            'color' => '#4361ec',
            'icon' => 'fa-solid fa-book',
            'lessons_total' => 20,
        ]);
    }

    public function test_inactive_class_is_hidden_from_student_portal(): void
    {
        $teacher = $this->makeTeacher('teacherone');
        $student = $this->makeStudent('studentone');
        $class = $this->makeClass($teacher, 'Inactive');
        $student->classes()->attach($class);

        Announcement::create([
            'category' => 'general',
            'title' => 'Hidden announcement',
            'body' => 'Only for the hidden class.',
            'school_class_id' => $class->id,
        ]);

        $this->actingAs($student->user)
            ->get(route('student.classes.index'))
            ->assertOk()
            ->assertDontSee('Hidden Class');

        $this->actingAs($student->user)
            ->get(route('student.classes.show', $class))
            ->assertNotFound();

        $this->actingAs($student->user)
            ->get(route('student.schedule.index'))
            ->assertOk()
            ->assertDontSee('Hidden Class');

        $this->actingAs($student->user)
            ->get(route('student.announcements.index'))
            ->assertOk()
            ->assertDontSee('Hidden announcement');
    }

    public function test_inactive_class_is_hidden_from_teacher_portal(): void
    {
        $teacher = $this->makeTeacher('teachertwo');
        $class = $this->makeClass($teacher, 'Inactive');

        $this->actingAs($teacher->user)
            ->get(route('teacher.dashboard'))
            ->assertOk()
            ->assertDontSee('Hidden Class');

        $this->actingAs($teacher->user)
            ->get(route('teacher.classes.index'))
            ->assertOk()
            ->assertDontSee('Hidden Class');

        $this->actingAs($teacher->user)
            ->get(route('teacher.myclasses.index'))
            ->assertOk()
            ->assertDontSee('Hidden Class');

        // Direct URLs are blocked as well, not just the lists.
        $this->actingAs($teacher->user)
            ->get(route('teacher.myclasses.show', $class))
            ->assertNotFound();

        $this->actingAs($teacher->user)
            ->get(route('teacher.attendance.class', $class))
            ->assertNotFound();
    }

    public function test_admin_can_activate_class_and_both_portals_then_show_it(): void
    {
        $admin = User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@school.test',
            'password' => 'password123',
            'role' => 'admin',
        ]);
        $teacher = $this->makeTeacher('teacherthree');
        $student = $this->makeStudent('studentthree');
        $class = $this->makeClass($teacher, 'Inactive');
        $student->classes()->attach($class);

        $this->actingAs($admin)->put(route('admin.classes.update', $class), [
            'name' => $class->name,
            'code' => $class->code,
            'section' => null,
            'major_id' => null,
            'room_id' => null,
            'teacher_id' => $teacher->id,
            'subject_id' => null,
            'color' => '#4361ec',
            'icon' => 'fa-solid fa-book',
            'status' => 'Active',
            'lessons_total' => 20,
        ])->assertRedirect(route('admin.classes.index'));

        $this->assertSame('Active', $class->fresh()->status);

        $this->actingAs($student->user)
            ->get(route('student.classes.index'))
            ->assertOk()
            ->assertSee('Hidden Class');

        $this->actingAs($teacher->user)
            ->get(route('teacher.dashboard'))
            ->assertOk()
            ->assertSee('Hidden Class');
    }
}
