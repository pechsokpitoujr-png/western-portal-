<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AnnouncementController extends Controller
{
    public function index()
    {
        return view('admin.announcements.index', [
            'announcements' => Announcement::with('schoolClass')->latest()->paginate(10),
        ]);
    }

    public function create()
    {
        return view('admin.announcements.create', [
            'classes' => SchoolClass::orderBy('name')->get(),
            'categories' => Announcement::CATEGORIES,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category' => ['required', Rule::in(array_keys(Announcement::CATEGORIES))],
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:2000'],
            'school_class_id' => ['nullable', 'exists:school_classes,id'],
            'event_date' => ['nullable', 'date'],
            'event_time' => ['nullable', 'date_format:H:i'],
            'room' => ['nullable', 'string', 'max:30'],
        ]);

        Announcement::create($data + [
            'author_name' => $request->user()->name,
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('admin.announcements.index')->with('success', 'Announcement posted.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return back()->with('success', 'Announcement deleted.');
    }
}
