<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    use Concerns;

    public function index(Request $request)
    {
        $date = $request->validate([
            'date' => ['sometimes', 'date_format:Y-m-d'],
        ])['date'] ?? now()->toDateString();

        $classes = $this->teacher()->activeClasses()
            ->with(['subject', 'room', 'students.user'])
            ->withCount('students')
            ->orderBy('name')
            ->get();

        // A class in the query string just highlights/scrolls to that class card.
        $focusClassId = $request->integer('class') ?: null;
        abort_if($focusClassId && !$classes->firstWhere('id', $focusClassId), 403);

        // All of the teacher's classes at once, so every class card has its own roster.
        $recordsByClass = Attendance::whereIn('school_class_id', $classes->pluck('id'))
            ->where('date', $date)
            ->get()
            ->groupBy('school_class_id')
            ->map(fn ($rows) => $rows->keyBy('student_id'));

        $cards = $classes->map(function ($class) use ($recordsByClass) {
            $students = $class->students->sortBy(fn ($s) => $s->name)->values();
            $records = $recordsByClass->get($class->id, collect());

            return [
                'class' => $class,
                'students' => $students,
                'records' => $records,
                'summary' => $this->summary($records),
                'unmarked' => max(0, $students->count() - $records->count()),
            ];
        });

        $allRecords = $recordsByClass->flatten();
        $totals = $this->summary($allRecords);
        $totals['unmarked'] = max(0, (int) $classes->sum('students_count') - $allRecords->count());

        return view('teacher.attendance.index', [
            'classes' => $classes,
            'cards' => $cards,
            'date' => $date,
            'statuses' => Attendance::STATUSES,
            'focusClassId' => $focusClassId,
            'totals' => $totals,
        ]);
    }

    /** Full attendance sheet for one class, opened by clicking its card. */
    public function show(Request $request, SchoolClass $schoolClass)
    {
        $class = $this->ownClass($schoolClass)->loadMissing(['subject', 'room']);

        $date = $request->validate([
            'date' => ['sometimes', 'date_format:Y-m-d'],
        ])['date'] ?? now()->toDateString();

        $students = $class->students()->with('user')->get()->sortBy(fn ($s) => $s->name)->values();

        $records = Attendance::where('school_class_id', $class->id)
            ->where('date', $date)
            ->get()
            ->keyBy('student_id');

        $classes = $this->teacher()->activeClasses()->orderBy('name')->get();

        return view('teacher.attendance.show', [
            'class' => $class,
            'classes' => $classes,
            'date' => $date,
            'students' => $students,
            'records' => $records,
            'statuses' => Attendance::STATUSES,
            'summary' => $this->summary($records),
            'unmarked' => max(0, $students->count() - $records->count()),
        ]);
    }

    /** Cumulative tracker: one row per student in one class, sorted by risk. */
    public function tracker(Request $request)
    {
        $filters = $request->validate([
            'class' => ['sometimes', 'integer'],
            'from' => ['sometimes', 'date_format:Y-m-d'],
            'to' => ['sometimes', 'date_format:Y-m-d'],
        ]);

        $classes = $this->teacher()->activeClasses()->orderBy('name')->get();
        $classId = !empty($filters['class']) ? (int) $filters['class'] : null;
        abort_if($classId && !$classes->firstWhere('id', $classId), 403);

        $from = $filters['from'] ?? now()->subDays(30)->toDateString();
        $to = $filters['to'] ?? now()->toDateString();
        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        $records = Attendance::query()
            ->whereIn('school_class_id', $classes->pluck('id'))
            ->whereBetween('date', [$from, $to])
            ->when($classId, fn ($q) => $q->where('school_class_id', $classId))
            ->with(['student.user', 'schoolClass', 'recorder'])
            ->orderByDesc('date')
            ->get();

        $rows = $records->groupBy(fn ($r) => $r->school_class_id . ':' . $r->student_id)
            ->map(function ($items) {
                $counts = $this->summary($items);
                $marked = array_sum($counts);
                $first = $items->first();

                return [
                    'class' => $first->schoolClass,
                    'student' => $first->student,
                    'counts' => $counts,
                    'marked' => $marked,
                    'presentRate' => $marked ? (int) round($counts['P'] / $marked * 100) : 0,
                    'latest' => $items->sortByDesc('date')->first(),
                ];
            })
            ->sort(function ($a, $b) {
                if ($a['counts']['U'] !== $b['counts']['U']) {
                    return $b['counts']['U'] <=> $a['counts']['U'];
                }

                return $a['presentRate'] <=> $b['presentRate'];
            })
            ->values();

        $totals = $this->summary($records);
        $totals['marked'] = array_sum($totals);
        $totals['students'] = $rows->count();
        $totals['presentRate'] = $totals['marked'] ? (int) round($totals['P'] / $totals['marked'] * 100) : 0;

        return view('teacher.attendance.tracker', [
            'classes' => $classes,
            'rows' => $rows,
            'totals' => $totals,
            'classId' => $classId,
            'from' => $from,
            'to' => $to,
        ]);
    }

    /** Full previous-attendance history for one student of this teacher. */
    public function student(Request $request, Student $student)
    {
        $allowedClassIds = $this->teacher()->activeClasses()->pluck('id');
        $classIds = $student->classes()
            ->whereIn('school_classes.id', $allowedClassIds)
            ->pluck('school_classes.id');

        abort_if($classIds->isEmpty(), 403, 'This student is not enrolled in one of your classes.');

        $classId = $request->integer('class') ?: null;
        abort_if($classId && !$classIds->contains($classId), 403);

        $records = Attendance::where('student_id', $student->id)
            ->whereIn('school_class_id', $classIds)
            ->when($classId, fn ($q) => $q->where('school_class_id', $classId))
            ->with(['schoolClass', 'recorder'])
            ->orderByDesc('date')
            ->get();

        $counts = $this->summary($records);
        $marked = array_sum($counts);

        return view('teacher.attendance.student', [
            'student' => $student,
            'classes' => $student->classes()
                ->whereIn('school_classes.id', $allowedClassIds)
                ->orderBy('school_classes.name')
                ->get(),
            'records' => $records,
            'counts' => $counts,
            'marked' => $marked,
            'presentRate' => $marked ? (int) round($counts['P'] / $marked * 100) : 0,
            'classId' => $classId,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'school_class_id' => ['required', 'integer'],
            'date' => ['required', 'date_format:Y-m-d'],
            'statuses' => ['required', 'array'],
            'statuses.*' => ['nullable', Rule::in(array_merge([''], array_keys(Attendance::STATUSES)))],
        ]);

        $class = $this->ownClass(SchoolClass::findOrFail($data['school_class_id']));
        $enrolled = $class->students()->pluck('students.id')->all();

        DB::transaction(function () use ($data, $class, $enrolled) {
            foreach ($data['statuses'] as $studentId => $status) {
                if (!in_array((int) $studentId, $enrolled, true)) {
                    continue; // ignore students that are not in this teacher's class
                }

                if (!$status) {
                    Attendance::where('school_class_id', $class->id)
                        ->where('student_id', $studentId)
                        ->where('date', $data['date'])
                        ->delete();
                    continue;
                }

                Attendance::updateOrCreate(
                    [
                        'school_class_id' => $class->id,
                        'student_id' => $studentId,
                        'date' => $data['date'],
                    ],
                    [
                        'status' => $status,
                        'recorded_by' => auth()->id(),
                    ]
                );
            }
        });

        return back()->with('success', 'Attendance saved.');
    }

    /** Counts of each status inside a collection of attendance records. */
    protected function summary($records): array
    {
        $counts = ['P' => 0, 'E' => 0, 'U' => 0];

        foreach ($records as $record) {
            if (isset($counts[$record->status])) {
                $counts[$record->status]++;
            }
        }

        return $counts;
    }
}
