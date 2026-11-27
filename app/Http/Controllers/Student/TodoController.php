<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Classwork;
use App\Models\Todo;
use App\Support\Fmt;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    use Concerns;

    public function index(Request $request)
    {
        $filter = in_array($request->query('filter'), ['pending', 'missed', 'done'], true) ? $request->query('filter') : 'all';

        $all = $request->user()->todos()->orderBy('date')->orderBy('time')->get();

        $counts = [
            'all' => $all->count(),
            'pending' => $all->where('status', 'pending')->count(),
            'missed' => $all->where('status', 'missed')->count(),
            'done' => $all->where('status', 'done')->count(),
        ];

        $visible = $filter === 'all' ? $all : $all->where('status', $filter);

        // group by day, label each day (Today / Tomorrow / ...)
        $groups = $visible->groupBy(fn ($t) => $t->date->toDateString())->map(function ($items, $date) {
            $d = \Carbon\Carbon::parse($date);
            $n = Fmt::daysFromToday($d);
            $name = $n === 0 ? 'Today' : ($n === 1 ? 'Tomorrow' : ($n === -1 ? 'Yesterday' : $d->format('l')));
            return ['name' => $name, 'sub' => Fmt::date($d), 'today' => $n === 0, 'items' => $items];
        });

        return view('student.todos.index', compact('groups', 'counts', 'filter'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'date' => ['required', 'date'],
            'time' => ['nullable', 'date_format:H:i'],
        ]);

        $request->user()->todos()->create($data);

        return redirect()->route('student.todos.index')->with('success', 'Task added');
    }

    public function toggle(Request $request, Todo $todo)
    {
        $this->own($todo);
        $todo->update(['done' => !$todo->done]);

        return back();
    }

    public function destroy(Todo $todo)
    {
        $this->own($todo);
        $todo->delete();

        return back()->with('success', 'Task deleted');
    }

    public function clearDone(Request $request)
    {
        $request->user()->todos()->where('done', true)->delete();

        return back()->with('success', 'Finished tasks removed');
    }

    /** "Add to To-Do" button on a classwork item. */
    public function fromClasswork(Request $request, Classwork $classwork)
    {
        $class = $this->enrolledClass($classwork->school_class_id);

        abort_unless($classwork->due_at, 422, 'This work has no due date.');

        $request->user()->todos()->firstOrCreate(
            ['classwork_id' => $classwork->id],
            ['title' => $class->name . ': ' . $classwork->title, 'date' => $classwork->due_at->toDateString()]
        );

        return back()->with('success', 'Added to your To-Do list');
    }

    private function own(Todo $todo): void
    {
        abort_unless($todo->user_id == auth()->id(), 403);
    }
}
