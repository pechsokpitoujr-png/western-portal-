<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ClassPost;
use App\Models\Classwork;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MyClassController extends Controller
{
    use Concerns;

    public function index()
    {
        $teacher = $this->teacher();

        return view('teacher.myclasses.index', [
            'classes' => $teacher->activeClasses()->with(['room', 'subject', 'major'])->withCount('students')->orderBy('name')->get(),
        ]);
    }

    public function show(SchoolClass $schoolClass)
    {
        $this->ownClass($schoolClass);
        $schoolClass->load(['room', 'subject', 'students.user']);

        return view('teacher.myclasses.show', [
            'class' => $schoolClass,
            'posts' => $schoolClass->posts()->latest()->take(10)->get(),
            'classworks' => $schoolClass->classworks()->orderByDesc('posted_at')->get(),
            'types' => Classwork::TYPES,
        ]);
    }

    public function storePost(Request $request, SchoolClass $schoolClass)
    {
        $this->ownClass($schoolClass);
        $data = $request->validate(['text' => ['required', 'string', 'max:2000']]);

        ClassPost::create($data + ['school_class_id' => $schoolClass->id, 'user_id' => $request->user()->id]);

        return back()->with('success', 'Posted to the class stream.');
    }

    public function storeClasswork(Request $request, SchoolClass $schoolClass)
    {
        $this->ownClass($schoolClass);
        $data = $request->validate([
            'topic' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:150'],
            'type' => ['required', Rule::in(array_keys(Classwork::TYPES))],
            'due_at' => ['nullable', 'date'],
            'points' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        Classwork::create($data + ['school_class_id' => $schoolClass->id, 'posted_at' => today()]);

        return back()->with('success', 'Classwork posted.');
    }
}
