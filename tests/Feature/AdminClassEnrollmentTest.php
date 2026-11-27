<?php

namespace Tests\Feature;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminClassEnrollmentTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@school.test',
            'password' => 'password123',
            'role' => 'admin',
        ]);
    }

    private function teacher(): Teacher
    {
        $user = User::create([
            'name' => 'Teacher One',
            'username' => 'teacherone',
            'email' => 'teacherone@school.test',
            'password' => 'password123',
            'role' => 'teacher',
        ]);

        return Teacher::create([
            'user_id' => $user->id,
            'teacher_code' => 'T001',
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

    private function payload(Teacher $teacher, array $studentIds = [], bool $withStudentsField = true): array
    {
        $data = [
            'name' => 'Math Class',
            'code' => 'MATH01',
            'section' => null,
            'major_id' => null,
            'room_id' => null,
            'teacher_id' => $teacher->id,
            'subject_id' => null,
            'color' => '#4361ec',
            'icon' => 'fa-solid fa-book',
            'status' => 'Active',
            'lessons_total' => 20,
            'students_present' => 1,
        ];

        if ($withStudentsField) {
            $data['students'] = $studentIds;
        }

        return $data;
    }

    public function test_admin_can_create_a_class_with_a_teacher_and_students(): void
    {
        $admin = $this->admin();
        $teacher = $this->teacher();
        $first = $this->student('S001');
        $second = $this->student('S002');

        $this->actingAs($admin)
            ->post(route('admin.classes.store'), $this->payload($teacher, [$first->id, $second->id]))
            ->assertRedirect(route('admin.classes.index'));

        $class = SchoolClass::where('code', 'MATH01')->firstOrFail();

        $this->assertSame($teacher->id, $class->teacher_id);
        $this->assertEqualsCanonicalizing(
            [$first->id, $second->id],
            $class->students()->pluck('students.id')->all()
        );

        $this->actingAs($teacher->user)
            ->get(route('teacher.students.index'))
            ->assertOk()
            ->assertSee($first->name)
            ->assertSee($second->name);
    }

    public function test_admin_can_clear_every_student_from_a_class(): void
    {
        $admin = $this->admin();
        $teacher = $this->teacher();
        $student = $this->student('S003');

        $class = SchoolClass::create($this->payload($teacher));
        $class->students()->attach($student);

        $this->actingAs($admin)
            ->put(route('admin.classes.update', $class), $this->payload($teacher, [], false))
            ->assertRedirect(route('admin.classes.index'));

        $this->assertCount(0, $class->fresh()->students);
    }
}
