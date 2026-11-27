<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Major;
use App\Models\Room;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SchoolClassController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $classes = SchoolClass::with(['major', 'room', 'teacher.user'])->withCount('students')
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")->orWhere('code', 'like', "%{$q}%")
                    ->orWhereHas('major', fn ($m) => $m->where('name', 'like', "%{$q}%"));
            }))
            ->orderBy('name')->paginate(10)->withQueryString();

        return view('admin.classes.index', ['classes' => $classes, 'q' => $q] + $this->counts());
    }

    public function create()
    {
        return view('admin.classes.form', $this->formData(new SchoolClass(['color' => '#4361ec', 'icon' => 'fa-solid fa-book', 'lessons_total' => 20])));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $students = $this->studentIds($request);

        $class = SchoolClass::create($data);

        if ($students !== null) {
            $class->students()->sync($students);
        }

        return redirect()->route('admin.classes.index')->with('success', 'Class added.');
    }

    public function edit(SchoolClass $schoolClass)
    {
        return view('admin.classes.form', $this->formData($schoolClass));
    }

    public function update(Request $request, SchoolClass $schoolClass)
    {
        $data = $this->validated($request);
        $students = $this->studentIds($request);

        $schoolClass->update($data);

        if ($students !== null) {
            $schoolClass->students()->sync($students);
        }

        return redirect()->route('admin.classes.index')->with('success', 'Class updated.');
    }

    public function destroy(SchoolClass $schoolClass)
    {
        $schoolClass->delete();

        return redirect()->route('admin.classes.index')->with('success', 'Class deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:30'],
            'section' => ['nullable', 'string', 'max:50'],
            'major_id' => ['nullable', 'exists:majors,id'],
            'room_id' => ['nullable', 'exists:rooms,id'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'subject_id' => ['nullable', 'exists:subjects,id'],
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'icon' => ['required', 'string', 'max:60'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
            'lessons_total' => ['required', 'integer', 'min:1', 'max:200'],
        ]);
    }

    /**
     * Student IDs picked in the form. Returns null when the student section was
     * not submitted at all (e.g. an API update), so enrollment is left untouched.
     * An empty array means the admin cleared every student.
     */
    private function studentIds(Request $request): ?array
    {
        if (! $request->has('students_present')) {
            return null;
        }

        return $request->validate([
            'students' => ['nullable', 'array'],
            'students.*' => ['exists:students,id'],
        ])['students'] ?? [];
    }

    private function formData(SchoolClass $class): array
    {
        return [
            'class' => $class,
            'majors' => Major::orderBy('name')->get(),
            'rooms' => Room::orderBy('code')->get(),
            'teachers' => Teacher::with('user')->orderBy('teacher_code')->get(),
            'subjects' => Subject::orderBy('code')->get(),
            'students' => Student::with('user')->orderBy('student_code')->get(),
        ];
    }

    private function counts(): array
    {
        return [
            'counts' => [
                'teachers' => Teacher::count(),
                'students' => \App\Models\Student::count(),
                'classes' => SchoolClass::count(),
                'subjects' => Subject::count(),
            ],
        ];
    }
}
