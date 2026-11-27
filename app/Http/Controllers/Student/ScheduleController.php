<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Support\WeekBuilder;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    use Concerns;

    public function index(Request $request)
    {
        $week = (int) $request->query('week', 0);
        $selected = (int) $request->query('day', now()->dayOfWeekIso);
        $selected = max(1, min(7, $selected));

        $built = WeekBuilder::build($this->student()->activeClasses()->pluck('school_classes.id'), $week);

        return view('student.schedule', [
            'days' => $built['days'],
            'monday' => $built['monday'],
            'week' => $week,
            'selected' => $selected,
            'today' => Carbon::today(),
            'nowTime' => now()->format('H:i'),
        ]);
    }
}
