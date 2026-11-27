<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Major;
use Illuminate\Http\Request;

class GradeController extends Controller
{
    use Concerns;

    public function index(Request $request)
    {
        $student = $this->student();
        $major = $request->query('major', 'all');
        $term = $request->query('term', 'all');

        $grades = $student->grades()->with(['subject.major', 'subject.teacher.user'])->get();

        // One "grade card" per major + term
        $cards = $grades->groupBy(fn ($g) => ($g->subject->major->name ?? 'Other') . '|' . $g->term)
            ->map(function ($items, $key) {
                [$majorName, $termName] = explode('|', $key);
                $graded = $items->filter(fn ($g) => $g->total !== null);
                $complete = $graded->count() === $items->count();

                return [
                    'major' => $majorName,
                    'term' => $termName,
                    'rows' => $items->sortBy(fn ($g) => $g->subject->code)->values(),
                    'complete' => $complete,
                    'avg' => $graded->count() ? $graded->avg('total') : null,
                    'gpa' => $complete && $graded->count() ? $graded->avg(fn ($g) => $g->scale['points']) : null,
                    'status' => $complete ? 'Completed' : 'In progress',
                ];
            })
            ->filter(fn ($c) => ($major === 'all' || $c['major'] === $major) && ($term === 'all' || $c['term'] === $term))
            ->sortBy(fn ($c) => $c['term'] . $c['major'])->values();

        // summary: GPA from graded subjects only
        $allRows = $cards->flatMap(fn ($c) => $c['rows']);
        $gradedRows = $allRows->filter(fn ($g) => $g->total !== null);

        return view('student.grades', [
            'cards' => $cards,
            'majorOptions' => $grades->map(fn ($g) => $g->subject->major->name ?? 'Other')->unique()->sort()->values(),
            'termOptions' => Grade::TERMS,
            'major' => $major, 'term' => $term,
            'gpa' => $gradedRows->count() ? $gradedRows->avg(fn ($g) => $g->scale['points']) : null,
            'subjectCount' => $allRows->count(),
        ]);
    }
}
