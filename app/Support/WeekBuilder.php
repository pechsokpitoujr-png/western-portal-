<?php

namespace App\Support;

use App\Models\Holiday;
use App\Models\Schedule;
use App\Models\ScheduleChange;
use Carbon\Carbon;

/**
 * Builds one week of timetable for a set of classes:
 * normal sessions + cancellations + makeup classes + holidays.
 * (PHP version of buildWeek() from the old schedule.js)
 */
class WeekBuilder
{
    /** @return array{monday: Carbon, days: array<int, array>} */
    public static function build($classIds, int $weekOffset = 0): array
    {
        $monday = Carbon::today()->startOfWeek(Carbon::MONDAY)->addWeeks($weekOffset);
        $sunday = $monday->copy()->addDays(6);

        $schedules = Schedule::with(['schoolClass.teacher.user', 'room'])
            ->whereIn('school_class_id', $classIds)->get();

        $changes = ScheduleChange::with(['schoolClass.teacher.user', 'room'])
            ->whereIn('school_class_id', $classIds)
            ->whereBetween('date', [$monday->toDateString(), $sunday->toDateString()])->get();

        $holidays = Holiday::whereBetween('date', [$monday->toDateString(), $sunday->toDateString()])
            ->get()->keyBy(fn ($h) => $h->date->toDateString());

        $days = [];
        for ($d = 1; $d <= 7; $d++) {
            $date = $monday->copy()->addDays($d - 1);
            $key = $date->toDateString();
            $holiday = $holidays->get($key);
            $items = [];

            foreach ($schedules->where('day', $d) as $s) {
                $item = [
                    'class' => $s->schoolClass, 'start' => $s->start_time, 'end' => $s->end_time,
                    'room' => $s->room->code ?? '', 'status' => 'normal', 'note' => '',
                ];
                $cancel = $changes->first(fn ($c) => $c->type === 'cancel'
                    && $c->school_class_id == $s->school_class_id && $c->date->toDateString() === $key);

                if ($holiday) {
                    $item['status'] = 'holiday';
                    $item['note'] = $holiday->name . ' - no class.';
                } elseif ($cancel) {
                    $item['status'] = 'cancelled';
                    $item['note'] = 'Class cancelled by the teacher. ' . $cancel->note;
                }
                $items[] = $item;
            }

            foreach ($changes->filter(fn ($c) => $c->type === 'makeup' && $c->date->toDateString() === $key) as $c) {
                $items[] = [
                    'class' => $c->schoolClass, 'start' => $c->start_time, 'end' => $c->end_time,
                    'room' => $c->room->code ?? '', 'status' => 'makeup', 'note' => (string) $c->note,
                ];
            }

            usort($items, fn ($a, $b) => strcmp($a['start'], $b['start']));

            $days[$d] = ['day' => $d, 'date' => $date, 'holiday' => $holiday, 'items' => $items];
        }

        return ['monday' => $monday, 'days' => $days];
    }
}
