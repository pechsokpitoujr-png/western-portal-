<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Classwork;
use App\Support\Fmt;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    use Concerns;

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $student = $this->student();

        $classes = $student->activeClasses()->with(['teacher.user', 'room'])
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('school_classes.name', 'like', "%{$q}%")
                    ->orWhere('school_classes.code', 'like', "%{$q}%")
                    ->orWhereHas('teacher.user', fn ($u) => $u->where('name', 'like', "%{$q}%"));
            }))
            ->orderBy('school_classes.name')->get();

        // how many pieces of work are due in the next 7 days, per class
        $dueSoon = Classwork::whereIn('school_class_id', $classes->pluck('id'))
            ->whereBetween('due_at', [today(), today()->addDays(7)])
            ->get()->groupBy('school_class_id')->map->count();

        return view('student.classes.index', compact('classes', 'dueSoon', 'q'));
    }

    public function show(Request $request, int $schoolClass)
    {
        $class = $this->enrolledClass($schoolClass);
        $tab = in_array($request->query('tab'), ['stream', 'classwork', 'people'], true) ? $request->query('tab') : 'stream';

        $work = $class->classworks()->orderByDesc('posted_at')->orderByDesc('id')->get();

        $upcoming = $work->filter(fn ($w) => $w->due_in !== null && $w->due_in >= 0 && $w->due_in <= 14)
            ->sortBy('due_in')->take(5)->values();

        // Stream = teacher posts + newly posted classwork, newest first
        $feed = $class->posts()->get()->map(fn ($p) => ['kind' => 'post', 'date' => $p->created_at->copy()->startOfDay(), 'text' => $p->text])
            ->concat($work->map(fn ($w) => ['kind' => 'work', 'date' => $w->posted_at, 'item' => $w]))
            ->sortByDesc('date')->values();

        $topics = $work->groupBy('topic');

        $addedToTodo = auth()->user()->todos()->whereIn('classwork_id', $work->pluck('id'))->pluck('classwork_id')->all();

        return view('student.classes.show', [
            'class' => $class,
            'tab' => $tab,
            'upcoming' => $upcoming,
            'feed' => $feed,
            'topics' => $topics,
            'people' => $tab === 'people' ? $class->students()->with('user')->get()->sortBy(fn ($s) => $s->name)->values() : collect(),
            'me' => $this->student()->id,
            'addedToTodo' => $addedToTodo,
            'openItem' => (int) $request->query('item'),
            'types' => Classwork::TYPES,
        ]);
    }
}
