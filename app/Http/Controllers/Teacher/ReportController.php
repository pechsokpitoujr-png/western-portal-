<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\SchoolClass;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    use Concerns;

    /** Overview: one clickable card per course the teacher handles. */
    public function index()
    {
        $teacher = $this->teacher();
        $classes = $teacher->activeClasses()->with(['major', 'subject'])->orderBy('name')->get();

        $lessons = Lesson::whereIn('school_class_id', $classes->pluck('id'))
            ->orderByDesc('week_start')->get()->groupBy('school_class_id');

        return view('teacher.reports.index', [
            'classes' => $classes,
            'lessons' => $lessons,
            'totalStudents' => Student::whereHas('classes', fn ($q) => $q->where('school_classes.teacher_id', $teacher->id)
                ->where('school_classes.status', 'Active'))->count(),
            'totalReports' => $lessons->flatten()->count(),
        ]);
    }

    /** Open one course: write the weekly report and review earlier reports. */
    public function show(Request $request, SchoolClass $schoolClass)
    {
        $this->ownClass($schoolClass);
        $schoolClass->load(['major', 'subject']);

        $weekOffset = max(0, min(1, (int) $request->query('week', 0)));
        $weekStart = now()->startOfWeek(Carbon::MONDAY)->addWeeks($weekOffset);
        $nextWeekStart = $weekStart->copy()->addWeek();

        $reports = $schoolClass->lessons()->orderByDesc('week_start')->get();
        $current = $reports->first(fn ($l) => $l->week_start->equalTo($weekStart));
        $next = $reports->first(fn ($l) => $l->week_start->equalTo($nextWeekStart));

        // Everything written before the week being edited - the teaching-report archive.
        $previous = $reports->filter(fn ($l) => $l->week_start->lt($weekStart))->values();

        return view('teacher.reports.show', [
            'class' => $schoolClass,
            'weekOffset' => $weekOffset,
            'weekStart' => $weekStart,
            'current' => $current,
            'next' => $next,
            'previous' => $previous,
            'totalReports' => $reports->count(),
            'doneReports' => $reports->where('is_done', true)->count(),
        ]);
    }

    /** Course status / manual lesson counter (kept from the old course page). */
    public function update(Request $request, SchoolClass $schoolClass)
    {
        $this->ownClass($schoolClass);

        $request->validate([
            'action' => ['nullable', 'in:plus,minus'],
            'course_status' => ['nullable', 'in:Ongoing,Finished'],
        ]);

        if ($request->action === 'plus') {
            $schoolClass->lessons_done = min($schoolClass->lessons_total, $schoolClass->lessons_done + 1);
            if ($schoolClass->lessons_done >= $schoolClass->lessons_total) {
                $schoolClass->course_status = 'Finished';
            }
        } elseif ($request->action === 'minus') {
            $schoolClass->lessons_done = max(0, $schoolClass->lessons_done - 1);
            $schoolClass->course_status = 'Ongoing';
        } elseif ($request->filled('course_status')) {
            $schoolClass->course_status = $request->course_status;
        }

        $schoolClass->save();

        return back()->with('success', 'Course updated.');
    }
}
