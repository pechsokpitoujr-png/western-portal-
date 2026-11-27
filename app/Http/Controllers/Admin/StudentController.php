<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Major;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $students = Student::with(['user', 'major', 'classes'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('student_code', 'like', "%{$q}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
                });
            })
            ->orderBy('student_code')
            ->paginate(10)->withQueryString();

        return view('admin.students.index', [
            'students' => $students,
            'q' => $q,
            'total' => Student::count(),
            'active' => Student::where('status', 'Active')->count(),
        ]);
    }

    public function create()
    {
        return view('admin.students.form', $this->formData(new Student()));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_code' => ['required', 'string', 'max:20', 'unique:students,student_code'],
            'name' => ['required', 'string', 'max:100'],
            'major_id' => ['nullable', 'exists:majors,id'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6'],
            'classes' => ['nullable', 'array'],
            'classes.*' => ['exists:school_classes,id'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'], 'username' => $data['username'], 'email' => $data['email'],
                'password' => $data['password'], 'role' => 'student',
            ]);
            $student = Student::create([
                'user_id' => $user->id, 'student_code' => $data['student_code'], 'major_id' => $data['major_id'] ?? null,
                'phone' => $data['phone'] ?? null, 'status' => $data['status'],
            ]);
            $student->classes()->sync($data['classes'] ?? []);
        });

        return redirect()->route('admin.students.index')->with('success', 'Student added.');
    }

    public function edit(Student $student)
    {
        return view('admin.students.form', $this->formData($student->load(['user', 'classes'])));
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'student_code' => ['required', 'string', 'max:20', Rule::unique('students', 'student_code')->ignore($student->id)],
            'name' => ['required', 'string', 'max:100'],
            'major_id' => ['nullable', 'exists:majors,id'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($student->user_id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($student->user_id)],
            'password' => ['nullable', 'string', 'min:6'],
            'classes' => ['nullable', 'array'],
            'classes.*' => ['exists:school_classes,id'],
        ]);

        DB::transaction(function () use ($data, $student) {
            $user = $student->user;
            $user->fill(['name' => $data['name'], 'username' => $data['username'], 'email' => $data['email']]);
            if (!empty($data['password'])) {
                $user->password = $data['password'];
            }
            $user->save();

            $student->update([
                'student_code' => $data['student_code'], 'major_id' => $data['major_id'] ?? null,
                'phone' => $data['phone'] ?? null, 'status' => $data['status'],
            ]);
            $student->classes()->sync($data['classes'] ?? []);
        });

        return redirect()->route('admin.students.index')->with('success', 'Student updated.');
    }

    public function destroy(Student $student)
    {
        $student->user()->delete();

        return redirect()->route('admin.students.index')->with('success', 'Student deleted.');
    }

    private function formData(Student $student): array
    {
        return [
            'student' => $student,
            'majors' => Major::orderBy('name')->get(),
            'allClasses' => SchoolClass::orderBy('name')->get(),
            'selectedClasses' => old('classes', $student->exists ? $student->classes->pluck('id')->all() : []),
        ];
    }
}
