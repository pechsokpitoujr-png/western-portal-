<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    public const DEPARTMENTS = [
        'Web Development', 'Computer Science', 'Creative Art and Design',
        'Accounting', 'Management', 'Business Administration', 'English For Communication', 'Law',
    ];

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $teachers = Teacher::with('user')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('teacher_code', 'like', "%{$q}%")
                        ->orWhere('department', 'like', "%{$q}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
                });
            })
            ->orderBy('teacher_code')
            ->paginate(10)->withQueryString();

        return view('admin.teachers.index', [
            'teachers' => $teachers,
            'q' => $q,
            'total' => Teacher::count(),
        ]);
    }

    public function create()
    {
        return view('admin.teachers.form', ['teacher' => new Teacher(), 'departments' => self::DEPARTMENTS]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'teacher_code' => ['required', 'string', 'max:20', 'unique:teachers,teacher_code'],
            'name' => ['required', 'string', 'max:100'],
            'department' => ['required', Rule::in(self::DEPARTMENTS)],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'room' => ['nullable', 'string', 'max:30'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'], 'username' => $data['username'], 'email' => $data['email'],
                'password' => $data['password'], 'role' => 'teacher',
            ]);
            Teacher::create([
                'user_id' => $user->id, 'teacher_code' => $data['teacher_code'],
                'department' => $data['department'], 'phone' => $data['phone'] ?? null, 'room' => $data['room'] ?? null,
            ]);
        });

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher added.');
    }

    public function edit(Teacher $teacher)
    {
        return view('admin.teachers.form', ['teacher' => $teacher->load('user'), 'departments' => self::DEPARTMENTS]);
    }

    public function update(Request $request, Teacher $teacher)
    {
        $data = $request->validate([
            'teacher_code' => ['required', 'string', 'max:20', Rule::unique('teachers', 'teacher_code')->ignore($teacher->id)],
            'name' => ['required', 'string', 'max:100'],
            'department' => ['required', Rule::in(self::DEPARTMENTS)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($teacher->user_id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'room' => ['nullable', 'string', 'max:30'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($teacher->user_id)],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        DB::transaction(function () use ($data, $teacher) {
            $user = $teacher->user;
            $user->fill(['name' => $data['name'], 'username' => $data['username'], 'email' => $data['email']]);
            if (!empty($data['password'])) {
                $user->password = $data['password'];
            }
            $user->save();

            $teacher->update([
                'teacher_code' => $data['teacher_code'], 'department' => $data['department'],
                'phone' => $data['phone'] ?? null, 'room' => $data['room'] ?? null,
            ]);
        });

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher updated.');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->user()->delete(); // teachers row is removed by the foreign key cascade

        return redirect()->route('admin.teachers.index')->with('success', 'Teacher deleted.');
    }
}
