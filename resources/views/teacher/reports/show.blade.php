@extends('layouts.teacher')
@section('title', 'Study Report - ' . ($class->subject->name ?? $class->name))

@section('content')
    <a class="back-link" href="{{ route('teacher.reports.index') }}"><i class="fa-solid fa-arrow-left"></i> All study reports</a>

    <div class="card report-hero">
        <div class="card-head">
            <div>
                <h3>{{ $class->subject->name ?? $class->name }}</h3>
                <div class="sub-text">{{ $class->major->name ?? '' }} &middot; {{ $class->name }}</div>
            </div>
            <span class="badge {{ $class->course_status === 'Finished' ? 'green' : 'blue' }}">{{ $class->course_status }}</span>
        </div>
        <div class="progress {{ $class->progress >= 100 ? 'done' : '' }}"><span style="width: {{ $class->progress }}%"></span></div>
        <small>{{ $class->lessons_done }} of {{ $class->lessons_total }} lessons completed ({{ $class->progress }}%)</small>
    </div>

    <div class="card-head report-section-head">
        <h3><i class="fa-solid fa-file-pen"></i> Weekly teaching report</h3>
        <div class="tools">
            <a href="{{ route('teacher.reports.show', ['schoolClass' => $class, 'week' => 0]) }}"
               class="btn small {{ $weekOffset === 0 ? '' : 'light' }}">This week</a>
            <a href="{{ route('teacher.reports.show', ['schoolClass' => $class, 'week' => 1]) }}"
               class="btn small {{ $weekOffset === 1 ? '' : 'light' }}">Next week</a>
        </div>
    </div>

    <div class="row2">
        <div class="card">
            <div class="lesson-head">
                <b><i class="fa-regular fa-calendar-days"></i> Week of {{ \App\Support\Fmt::date($weekStart) }}</b>
                @if ($current)
                    <span class="badge {{ $current->is_done ? 'green' : 'blue' }}">{{ $current->is_done ? 'Done' : 'Planned' }}</span>
                @else
                    <span class="badge gray">Not written yet</span>
                @endif
            </div>

            <form method="POST" action="{{ route('teacher.reports.lessons.store', $class) }}" class="lesson-form">
                @csrf
                <input type="hidden" name="week_start" value="{{ $weekStart->toDateString() }}">
                <div class="field">
                    <label>Topic</label>
                    <input type="text" name="topic" maxlength="150" required
                           value="{{ old('topic', $current->topic ?? '') }}"
                           placeholder="e.g. Week 10 - Cookies & sessions">
                </div>
                <div class="field">
                    <label>What you covered</label>
                    <textarea name="notes" rows="4" maxlength="2000"
                              placeholder="Key points, activities, homework...">{{ old('notes', $current->notes ?? '') }}</textarea>
                </div>
                <div class="field">
                    <label>Follow-up for next week</label>
                    <textarea name="follow_up" rows="3" maxlength="2000"
                              placeholder="What should you continue or prepare next week?">{{ old('follow_up', $current->follow_up ?? '') }}</textarea>
                </div>
                <div class="field status-field">
                    <label>Status</label>
                    <select name="status">
                        <option value="planned" @selected(old('status', $current->status ?? 'planned') === 'planned')>Planned</option>
                        <option value="done" @selected(old('status', $current->status ?? 'planned') === 'done')>Done</option>
                    </select>
                </div>
                @foreach ($errors->all() as $error) <span class="field-error">{{ $error }}</span> @endforeach
                <button class="btn small" type="submit">{{ $current ? 'Update report' : 'Save report' }}</button>
            </form>

            @if ($current)
                <div class="lesson-tools">
                    <form method="POST" action="{{ route('teacher.reports.lessons.toggle', $current) }}">
                        @csrf @method('PATCH')
                        <button class="btn light small" type="submit">
                            <i class="fa-solid {{ $current->is_done ? 'fa-rotate-left' : 'fa-check' }}"></i>
                            {{ $current->is_done ? 'Mark planned' : 'Mark done' }}
                        </button>
                    </form>
                    @if (filled($current->follow_up) && ! $next)
                        <form method="POST" action="{{ route('teacher.reports.lessons.prepare-next', $current) }}">
                            @csrf
                            <button class="btn light small" type="submit"><i class="fa-solid fa-arrow-right"></i> Plan next week</button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('teacher.reports.lessons.destroy', $current) }}" data-confirm="Delete this report?">
                        @csrf @method('DELETE')
                        <button class="btn light small delete-btn" type="submit"><i class="fa-solid fa-trash"></i></button>
                    </form>
                </div>
            @endif

            <div class="next-line">
                <b>Next week:</b> {{ $next ? $next->topic : 'Nothing planned yet' }}
            </div>
        </div>

        <div>
            <div class="card">
                <div class="card-head"><h3>Course settings</h3></div>
                {{-- Status and manual counter are separate forms so both actions work correctly --}}
                <form method="POST" action="{{ route('teacher.reports.update', $class) }}">
                    @csrf @method('PATCH')
                    <label for="course_status">Status</label>
                    <select id="course_status" name="course_status" onchange="this.form.submit()" style="width:100%">
                        <option value="Ongoing" @selected($class->course_status === 'Ongoing')>Ongoing</option>
                        <option value="Finished" @selected($class->course_status === 'Finished')>Finished</option>
                    </select>
                </form>
                <form method="POST" action="{{ route('teacher.reports.update', $class) }}" class="course-actions">
                    @csrf @method('PATCH')
                    <button class="btn light small" name="action" value="minus" type="submit">- Lesson</button>
                    <button class="btn small" name="action" value="plus" type="submit">+ Lesson</button>
                </form>
            </div>

            <div class="card">
                <div class="card-head"><h3>Report summary</h3></div>
                <div class="report-stats">
                    <div><span>Written</span><b>{{ $totalReports }}</b></div>
                    <div><span>Done</span><b>{{ $doneReports }}</b></div>
                    <div><span>Earliest</span><b>{{ $previous->isNotEmpty() ? \App\Support\Fmt::short($previous->last()->week_start) : '-' }}</b></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <h3><i class="fa-regular fa-folder-open"></i> Previous teaching reports ({{ $previous->count() }})</h3>
            <span class="sub-text">Select a week to read what was taught and what needed follow-up.</span>
        </div>

        @forelse ($previous as $report)
            <details class="lesson-history report-history">
                <summary>
                    <span class="report-summary-text">
                        <b>{{ \App\Support\Fmt::date($report->week_start) }}</b>
                        <small>{{ $report->topic }}</small>
                    </span>
                    <span class="badge {{ $report->is_done ? 'green' : 'gray' }}">{{ $report->is_done ? 'Done' : 'Planned' }}</span>
                </summary>
                <div class="report-detail">
                    <div>
                        <b>What you covered</b>
                        <p>{{ filled($report->notes) ? $report->notes : 'No notes recorded.' }}</p>
                    </div>
                    <div>
                        <b>Follow-up for next week</b>
                        <p class="follow-up">{{ filled($report->follow_up) ? $report->follow_up : 'No follow-up recorded.' }}</p>
                    </div>
                    @if ($report->is_done)
                        <small>Completed on {{ \App\Support\Fmt::short($report->done_at) }}</small>
                    @endif
                </div>
            </details>
        @empty
            <p class="sub-text">No earlier teaching reports for this course yet.</p>
        @endforelse
    </div>
@endsection
