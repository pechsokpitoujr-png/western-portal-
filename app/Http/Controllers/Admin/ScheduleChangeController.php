<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Holiday;
use App\Models\Room;
use App\Models\ScheduleChange;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

/** Cancelled classes, makeup classes and school holidays (the CHANGES + HOLIDAYS arrays in data.js). */
class ScheduleChangeController extends Controller
{
    public function index()
    {
        return view('admin.schedule.changes', [
            'changes' => ScheduleChange::with(['schoolClass', 'room'])->orderByDesc('date')->get(),
            'holidays' => Holiday::orderByDesc('date')->get(),
            'classes' => SchoolClass::orderBy('name')->get(),
            'rooms' => Room::orderBy('code')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => ['required', 'in:cancel,makeup'],
            'school_class_id' => ['required', 'exists:school_classes,id'],
            'date' => ['required', 'date'],
            'start_time' => ['required_if:type,makeup', 'nullable', 'date_format:H:i'],
            'end_time' => ['required_if:type,makeup', 'nullable', 'date_format:H:i', 'after:start_time'],
            'room_id' => ['nullable', 'exists:rooms,id'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        ScheduleChange::create($data);

        return back()->with('success', 'Schedule change saved.');
    }

    public function destroy(ScheduleChange $change)
    {
        $change->delete();

        return back()->with('success', 'Change removed.');
    }

    public function storeHoliday(Request $request)
    {
        Holiday::create($request->validate([
            'date' => ['required', 'date'],
            'name' => ['required', 'string', 'max:100'],
        ]));

        return back()->with('success', 'Holiday added.');
    }

    public function destroyHoliday(Holiday $holiday)
    {
        $holiday->delete();

        return back()->with('success', 'Holiday removed.');
    }
}
