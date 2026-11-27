<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GradeController extends Controller
{
    use Concerns;

    /** Grid of class cards, like the My Classes page. */
    public function index()
    {
        $classes = $this->teacher()->activeClasses()
            ->with(['subject', 'room', 'major', 'students.user'])
            ->withCount('students')
            ->orderBy('name')
            ->get();

        $this->ensureGradeRows($classes);

        $cards = $classes->filter(fn ($class) => $class->subject_id)
            ->map(function ($class) {
                $summary = $this->summary($this->rowsForClass($class));
                $total = $summary['total'];

                return [
                    'class' => $class,
                    'total' => $total,
                    'completed' => $summary['completed'],
                    'pending' => $summary['pending'],
                    'average' => $summary['average'],
                    'percent' => $total ? (int) round($summary['completed'] / $total * 100) : 0,
                ];
            })->values();

        return view('teacher.grades', ['cards' => $cards]);
    }

    /** One class: its student roster and grade inputs. */
    public function showClass(SchoolClass $schoolClass)
    {
        $class = $this->ownClass($schoolClass)
            ->load(['subject', 'room', 'major', 'students.user']);
        abort_unless($class->subject_id, 403, 'This class has no subject linked.');

        $this->ensureGradeRows(collect([$class]));

        $classes = $this->teacher()->activeClasses()
            ->with('subject')->whereNotNull('subject_id')
            ->orderBy('name')->get();

        $rows = $this->rowsForClass($class);

        return view('teacher.grades.class', [
            'class' => $class,
            'rows' => $rows,
            'summary' => $this->summary($rows),
            'classes' => $classes,
            'term' => Grade::CURRENT_TERM,
        ]);
    }

    /** Save every score entered on one class page. */
    public function saveClass(Request $request)
    {
        $data = $request->validate([
            'school_class_id' => ['required', 'integer'],
            'scores' => ['required', 'array'],
            'scores.*' => ['required', 'array'],
            'scores.*.attendance' => ['nullable', 'integer', 'min:0', 'max:10'],
            'scores.*.assignment' => ['nullable', 'integer', 'min:0', 'max:20'],
            'scores.*.midterm' => ['nullable', 'integer', 'min:0', 'max:30'],
            'scores.*.final' => ['nullable', 'integer', 'min:0', 'max:40'],
        ]);

        $class = $this->ownClass(SchoolClass::findOrFail($data['school_class_id']));
        abort_unless($class->subject_id, 403, 'This class has no subject linked.');

        $enrolled = $class->students()->pluck('students.id')->all();
        $grades = Grade::whereIn('id', array_keys($data['scores']))
            ->where('subject_id', $class->subject_id)
            ->whereIn('student_id', $enrolled)
            ->where('term', Grade::CURRENT_TERM)
            ->get()
            ->keyBy('id');

        DB::transaction(function () use ($data, $grades) {
            foreach ($data['scores'] as $gradeId => $values) {
                if (!$grades->has($gradeId)) {
                    continue; // ignore grades that are not in this teacher's class
                }

                $changes = [];
                foreach (['attendance', 'assignment', 'midterm', 'final'] as $part) {
                    if (array_key_exists($part, $values)) {
                        $changes[$part] = $values[$part];
                    }
                }

                if ($changes) {
                    $grades->get($gradeId)->update($changes);
                }
            }
        });

        return back()->with('success', 'Grades saved for ' . $class->name . '.');
    }

    /** Kept for compatibility with any direct single-grade updates. */
    public function update(Request $request, Grade $grade)
    {
        abort_unless($grade->subject && $grade->subject->teacher_id == $this->teacher()->id, 403);

        $data = $request->validate([
            'attendance' => ['nullable', 'integer', 'min:0', 'max:10'],
            'assignment' => ['nullable', 'integer', 'min:0', 'max:20'],
            'midterm' => ['nullable', 'integer', 'min:0', 'max:30'],
            'final' => ['nullable', 'integer', 'min:0', 'max:40'],
        ]);

        $grade->update($data);

        return back()->with('success', 'Grade saved.');
    }

    /** Create a current-term grade row for every enrolled student. */
    protected function ensureGradeRows($classes): void
    {
        foreach ($classes as $class) {
            if (!$class->subject_id) continue;

            $existing = Grade::where('subject_id', $class->subject_id)
                ->where('term', Grade::CURRENT_TERM)
                ->whereIn('student_id', $class->students->pluck('id'))
                ->pluck('student_id')->all();

            foreach ($class->students as $student) {
                if (!in_array($student->id, $existing)) {
                    Grade::create([
                        'student_id' => $student->id,
                        'subject_id' => $class->subject_id,
                        'term' => Grade::CURRENT_TERM,
                    ]);
                }
            }
        }
    }

    /** Students of one class paired with their grade row. */
    protected function rowsForClass(SchoolClass $class)
    {
        $grades = Grade::where('subject_id', $class->subject_id)
            ->where('term', Grade::CURRENT_TERM)
            ->get()
            ->keyBy('student_id');

        return $class->students->sortBy(fn ($s) => $s->name)->values()
            ->map(function ($student) use ($class, $grades) {
                $grade = $grades->get($student->id) ?: Grade::create([
                    'student_id' => $student->id,
                    'subject_id' => $class->subject_id,
                    'term' => Grade::CURRENT_TERM,
                ]);

                return ['student' => $student, 'grade' => $grade];
            });
    }

    /** Completion counters used by both the card grid and the class page. */
    protected function summary($rows): array
    {
        $graded = $rows->pluck('grade')->filter(fn ($g) => $g->total !== null);

        return [
            'total' => $rows->count(),
            'completed' => $graded->count(),
            'pending' => $rows->count() - $graded->count(),
            'average' => $graded->count() ? $graded->avg('total') : null,
        ];
    }
}
