<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    /** Slot groups used to build the weekly timetable rows. */
    public const SLOTS = [
        'Morning'   => ['from' => '00:00', 'to' => '11:59', 'label' => '8:00 - 11:00'],
        'Afternoon' => ['from' => '12:00', 'to' => '17:29', 'label' => '14:00 - 17:00'],
        'Evening'   => ['from' => '17:30', 'to' => '23:59', 'label' => '17:30 - 20:30'],
    ];

    public function index(Request $request)
    {
        $classId = $request->integer('class') ?: null;

        $schedules = Schedule::with(['schoolClass.teacher.user', 'room'])
            ->when($classId, fn ($q) => $q->where('school_class_id', $classId))
            ->orderBy('start_time')->get();

        // grid[slotName][day] = [schedule, schedule...]
        $grid = [];
        foreach (self::SLOTS as $name => $slot) {
            foreach (Schedule::DAYS as $day => $_) {
                $grid[$name][$day] = $schedules->filter(fn ($s) => $s->day == $day
                    && $s->start_time >= $slot['from'] && $s->start_time <= $slot['to'])->values();
            }
        }

        return view('admin.schedule.index', [
            'grid' => $grid,
            'slots' => self::SLOTS,
            'classes' => SchoolClass::orderBy('name')->get(),
            'classId' => $classId,
            'counts' => [
                'teachers' => Teacher::count(), 'students' => Student::count(),
                'classes' => SchoolClass::count(), 'subjects' => Subject::count(),
            ],
        ]);
    }

    public function create()
    {
        return view('admin.schedule.create', [
            'classes' => SchoolClass::orderBy('name')->get(),
            'rooms' => Room::orderBy('code')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'day' => ['required', 'integer', 'between:1,7'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'room_id' => ['nullable', 'exists:rooms,id'],
        ]);

        Schedule::create($data);

        return redirect()->route('admin.schedule.index')->with('success', 'Schedule added.');
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();

        return back()->with('success', 'Schedule removed.');
    }
}
