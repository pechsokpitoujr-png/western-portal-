<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnnouncementController extends Controller
{
    use Concerns;

    public function index(Request $request)
    {
        $student = $this->student();
        $cat = (string) $request->query('cat', 'all');
        $filter = array_key_exists($cat, Announcement::CATEGORIES) ? $cat : 'all';
        $q = trim((string) $request->query('q'));

        $all = Announcement::visibleTo($student)->with('schoolClass')->latest()->get();

        $readIds = DB::table('announcement_reads')->where('user_id', $request->user()->id)
            ->pluck('announcement_id')->all();

        $list = $all
            ->when($filter !== 'all', fn ($c) => $c->where('category', $filter))
            ->when($q !== '', fn ($c) => $c->filter(fn ($a) => str_contains(
                mb_strtolower($a->title . ' ' . $a->body . ' ' . ($a->schoolClass->name ?? '')),
                mb_strtolower($q)
            )));

        return view('student.announcements', [
            'list' => $list->values(),
            'counts' => $all->groupBy('category')->map->count(),
            'total' => $all->count(),
            'readIds' => $readIds,
            'filter' => $filter,
            'q' => $q,
            'categories' => Announcement::CATEGORIES,
        ]);
    }

    public function read(Request $request, Announcement $announcement)
    {
        $announcement->readers()->syncWithoutDetaching([$request->user()->id]);

        return back();
    }

    public function readAll(Request $request)
    {
        $userId = $request->user()->id;

        $rows = Announcement::visibleTo($this->student())->pluck('id')
            ->map(fn ($id) => ['announcement_id' => $id, 'user_id' => $userId])->all();

        if ($rows) {
            DB::table('announcement_reads')->insertOrIgnore($rows);
        }

        return back()->with('success', 'All announcements marked as read');
    }
}
