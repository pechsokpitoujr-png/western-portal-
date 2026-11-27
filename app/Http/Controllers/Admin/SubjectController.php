<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Major;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $subjects = Subject::with(['major', 'teacher.user'])
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('code', 'like', "%{$q}%")->orWhere('name', 'like', "%{$q}%");
            }))
            ->orderBy('code')->paginate(10)->withQueryString();

        return view('admin.subjects.index', [
            'subjects' => $subjects,
            'q' => $q,
            'counts' => [
                'teachers' => Teacher::count(), 'students' => Student::count(),
                'classes' => SchoolClass::count(), 'subjects' => Subject::count(),
            ],
        ]);
    }

    public function create()
    {
        return view('admin.subjects.form', $this->formData(new Subject(['credit_hours' => 45])));
    }

    public function store(Request $request)
    {
        Subject::create($this->validated($request));

        return redirect()->route('admin.subjects.index')->with('success', 'Subject added.');
    }

    public function edit(Subject $subject)
    {
        return view('admin.subjects.form', $this->formData($subject));
    }

    public function update(Request $request, Subject $subject)
    {
        $subject->update($this->validated($request, $subject));

        return redirect()->route('admin.subjects.index')->with('success', 'Subject updated.');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();

        return redirect()->route('admin.subjects.index')->with('success', 'Subject deleted.');
    }

    private function validated(Request $request, ?Subject $subject = null): array
    {
        return $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('subjects', 'code')->ignore($subject?->id)],
            'name' => ['required', 'string', 'max:100'],
            'major_id' => ['nullable', 'exists:majors,id'],
            'credit_hours' => ['required', 'integer', 'min:1', 'max:500'],
            'teacher_id' => ['nullable', 'exists:teachers,id'],
            'status' => ['required', Rule::in(['Active', 'Inactive'])],
        ]);
    }

    private function formData(Subject $subject): array
    {
        return [
            'subject' => $subject,
            'majors' => Major::orderBy('name')->get(),
            'teachers' => Teacher::with('user')->orderBy('teacher_code')->get(),
        ];
    }
}
