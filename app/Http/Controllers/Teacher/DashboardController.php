<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Lesson;
use App\Models\Schedule;
use App\Models\Student;
use Carbon\Carbon;

class DashboardController extends Controller
{
    use Concerns;

    public function index()
    {
        $teacher = $this->teacher();
        $classes = $teacher->activeClasses()
            ->with(['major', 'room', 'subject'])
            ->withCount('students')
            ->orderBy('name')
            ->get();
        $classIds = $classes->pluck('id');

        $today = Schedule::with(['schoolClass.major', 'room'])
            ->whereIn('school_class_id', $classIds)
            ->where('day', now()->dayOfWeekIso)->orderBy('start_time')->get();

        // What the teacher needs to remember for the coming week.
        $nextMonday = now()->startOfWeek(Carbon::MONDAY)->addWeek();
        $lessons = Lesson::whereIn('school_class_id', $classIds)->get()->groupBy('school_class_id');

        $reminders = $classes->map(function ($class) use ($lessons, $nextMonday) {
            $rows = $lessons->get($class->id, collect());

            return [
                'class' => $class,
                'next' => $rows->first(fn ($l) => $l->week_start->equalTo($nextMonday)),
                'followUp' => $rows->filter(fn ($l) => $l->is_done && filled($l->follow_up))
                    ->sortByDesc('week_start')->first(),
            ];
        });

        // Today's attendance across all of this teacher's classes.
        $attendanceToday = Attendance::whereIn('school_class_id', $classIds)
            ->where('date', now()->toDateString())->get();

        $attendanceSummary = ['P' => 0, 'E' => 0, 'U' => 0];
        foreach ($attendanceToday as $record) {
            if (array_key_exists($record->status, $attendanceSummary)) {
                $attendanceSummary[$record->status]++;
            }
        }
        $attendanceSummary['unmarked'] = max(0, (int) $classes->sum('students_count') - $attendanceToday->count());

        // A card per class with its attendance summary for the dashboard overview.
        $recordsByClass = $attendanceToday->groupBy('school_class_id');

        $attendanceByClass = $classes->map(function ($class) use ($recordsByClass) {
            $records = $recordsByClass->get($class->id, collect());

            return [
                'class' => $class,
                'students_count' => $class->students_count,
                'summary' => [
                    'P' => $records->where('status', 'P')->count(),
                    'E' => $records->where('status', 'E')->count(),
                    'U' => $records->where('status', 'U')->count(),
                    'unmarked' => max(0, $class->students_count - $records->count()),
                ],
            ];
        });

        // Students with recent unexcused absences - the dashboard "tracker" shortlist.
        $recentFrom = now()->subDays(30)->toDateString();
        $recent = Attendance::whereIn('school_class_id', $classIds)
            ->whereBetween('date', [$recentFrom, now()->toDateString()])
            ->with(['student.user', 'schoolClass'])
            ->get();

        $attendanceWatchlist = $recent->groupBy(fn ($r) => $r->school_class_id . ':' . $r->student_id)
            ->map(function ($items) {
                $counts = ['P' => 0, 'E' => 0, 'U' => 0];
                foreach ($items as $record) {
                    if (array_key_exists($record->status, $counts)) {
                        $counts[$record->status]++;
                    }
                }
                $marked = array_sum($counts);
                $first = $items->first();

                return [
                    'student' => $first->student,
                    'class' => $first->schoolClass,
                    'absences' => $counts['U'],
                    'marked' => $marked,
                    'presentRate' => $marked ? (int) round($counts['P'] / $marked * 100) : 0,
                ];
            })
            ->filter(fn ($row) => $row['absences'] > 0)
            ->sortByDesc('absences')
            ->take(5)
            ->values();

        return view('teacher.dashboard', [
            'classes' => $classes,
            'today' => $today,
            'reminders' => $reminders,
            'nextMonday' => $nextMonday,
            'attendanceSummary' => $attendanceSummary,
            'attendanceByClass' => $attendanceByClass,
            'attendanceWatchlist' => $attendanceWatchlist,
            'nowTime' => now()->format('H:i'),
            'totalStudents' => Student::whereHas('classes', fn ($q) => $q->where('school_classes.teacher_id', $teacher->id)
                ->where('school_classes.status', 'Active'))->count(),
            'totalCourses' => $classes->pluck('subject_id')->filter()->unique()->count(),
        ]);
    }
}
