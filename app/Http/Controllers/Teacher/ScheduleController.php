<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Admin\ScheduleController as AdminSchedule;
use App\Http\Controllers\Controller;
use App\Models\Schedule;

class ScheduleController extends Controller
{
    use Concerns;

    public function index()
    {
        $classIds = $this->teacher()->activeClasses()->pluck('id');

        $schedules = Schedule::with(['schoolClass', 'room'])->whereIn('school_class_id', $classIds)->orderBy('start_time')->get();

        $grid = [];
        foreach (AdminSchedule::SLOTS as $name => $slot) {
            foreach (Schedule::DAYS as $day => $_) {
                $grid[$name][$day] = $schedules->filter(fn ($s) => $s->day == $day
                    && $s->start_time >= $slot['from'] && $s->start_time <= $slot['to'])->values();
            }
        }

        return view('teacher.schedule', [
            'grid' => $grid,
            'slots' => AdminSchedule::SLOTS,
            'todayNo' => now()->dayOfWeekIso,
            'today' => $schedules->where('day', now()->dayOfWeekIso)->values(),
        ]);
    }
}
