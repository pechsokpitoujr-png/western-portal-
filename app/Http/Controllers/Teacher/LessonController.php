<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\SchoolClass;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LessonController extends Controller
{
    use Concerns;

    /** Create or update the lesson recorded for one week of one class. */
    public function store(Request $request, SchoolClass $schoolClass)
    {
        $this->ownClass($schoolClass);

        $data = $request->validate([
            'week_start' => ['required', 'date_format:Y-m-d'],
            'topic' => ['required', 'string', 'max:150'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'follow_up' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:planned,done'],
        ]);

        $weekStart = Carbon::parse($data['week_start'])->startOfWeek(Carbon::MONDAY)->toDateString();

        $existing = Lesson::where('school_class_id', $schoolClass->id)
            ->where('week_start', $weekStart)->first();

        $lesson = Lesson::updateOrCreate(
            ['school_class_id' => $schoolClass->id, 'week_start' => $weekStart],
            [
                'topic' => $data['topic'],
                'notes' => $data['notes'] ?? null,
                'follow_up' => $data['follow_up'] ?? null,
                'status' => $data['status'],
                'done_at' => $data['status'] === Lesson::DONE ? now()->toDateString() : null,
            ]
        );

        $this->syncProgress($schoolClass, $existing?->is_done ?? false, $lesson->is_done);

        return back()->with('success', 'Teaching report saved for the week of ' . $lesson->week_start->format('M j') . '.');
    }

    public function toggle(Lesson $lesson)
    {
        $this->ownClass($lesson->schoolClass);

        $wasDone = $lesson->is_done;
        $lesson->status = $wasDone ? Lesson::PLANNED : Lesson::DONE;
        $lesson->done_at = $wasDone ? null : now()->toDateString();
        $lesson->save();

        $this->syncProgress($lesson->schoolClass, $wasDone, ! $wasDone);

        return back()->with('success', $wasDone
            ? 'Report moved back to planned.'
            : 'Report marked as done - course progress updated.');
    }

    /** Turn the follow-up note into an actual lesson for the following week. */
    public function prepareNext(Lesson $lesson)
    {
        $this->ownClass($lesson->schoolClass);

        if (blank($lesson->follow_up)) {
            return back()->with('error', 'Write a follow-up note before preparing next week.');
        }

        $nextWeek = $lesson->week_start->copy()->addWeek();

        $exists = Lesson::where('school_class_id', $lesson->school_class_id)
            ->where('week_start', $nextWeek)->exists();

        if ($exists) {
            return back()->with('error', 'Next week already has a lesson for this class.');
        }

        Lesson::create([
            'school_class_id' => $lesson->school_class_id,
            'week_start' => $nextWeek,
            'topic' => Str::limit($lesson->follow_up, 150, ''),
            'notes' => 'Follow-up from the week of ' . $lesson->week_start->format('M j') . '.',
            'status' => Lesson::PLANNED,
        ]);

        return back()->with('success', 'Next week is planned - it now shows on your dashboard.');
    }

    public function destroy(Lesson $lesson)
    {
        $this->ownClass($lesson->schoolClass);

        $class = $lesson->schoolClass;
        $wasDone = $lesson->is_done;

        $lesson->delete();
        $this->syncProgress($class, $wasDone, false);

        return back()->with('success', 'Report removed.');
    }

    /** Keep the course progress counter in step with completed lessons. */
    private function syncProgress(SchoolClass $class, bool $wasDone, bool $isDone): void
    {
        if ($wasDone === $isDone) {
            return;
        }

        $class->lessons_done = max(0, min(
            $class->lessons_total,
            $class->lessons_done + ($isDone ? 1 : -1)
        ));
        $class->course_status = $class->lessons_done >= $class->lessons_total ? 'Finished' : 'Ongoing';
        $class->save();
    }
}
