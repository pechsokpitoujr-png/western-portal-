@extends('layouts.teacher')
@section('title', 'Dashboard')

@section('content')
    <div class="infor-cart">
        <div class="total-cart students"><div class="icon"><i class="fa-solid fa-users"></i></div>
            <div class="info"><h4>Total Students</h4><p>{{ $totalStudents }}</p></div></div>
        <div class="total-cart class"><div class="icon"><i class="fa-solid fa-school"></i></div>
            <div class="info"><h4>Total Classes</h4><p>{{ $classes->count() }}</p></div></div>
        <div class="total-cart sub"><div class="icon"><i class="fa-solid fa-book"></i></div>
            <div class="info"><h4>Total Courses</h4><p>{{ $totalCourses }}</p></div></div>
    </div>

    <div class="row2">
        <div class="card">
            <div class="card-head"><h3>Today's Class Schedule</h3></div>
            <div class="table-container">
                <table>
                    <thead><tr><th>Time</th><th>Class</th><th>Major</th><th>Room</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse ($today as $s)
                        <tr>
                            <td>{{ \App\Support\Fmt::time($s->start_time) }} - {{ \App\Support\Fmt::time($s->end_time) }}</td>
                            <td>{{ $s->schoolClass->name }}</td>
                            <td>{{ $s->schoolClass->major->name ?? '-' }}</td>
                            <td>{{ $s->room->code ?? '-' }}</td>
                            <td>
                                @if ($nowTime >= $s->start_time && $nowTime < $s->end_time)
                                    <span class="badge blue">Ongoing</span>
                                @elseif ($nowTime < $s->start_time)
                                    <span class="badge orange">Upcoming</span>
                                @else
                                    <span class="badge green">Finished</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty-row">No classes today.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-head"><h3>All Classes</h3></div>
            @forelse ($classes as $c)
                @php $color = $c->color ?: '#4361EC'; @endphp
                <div class="mini-item class-mini" style="--gc: {{ $color }}">
                    <span class="mini-class">
                        <span class="class-dot"><i class="{{ $c->icon ?: 'fa-solid fa-book-open' }}"></i></span>
                        <span><b>{{ $c->name }}</b><small>{{ $c->subject->name ?? $c->code }}</small></span>
                    </span>
                    <span class="badge blue">{{ $c->students_count }} students</span>
                </div>
            @empty
                <p class="sub-text">No classes assigned yet.</p>
            @endforelse
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <h3><i class="fa-regular fa-calendar-check"></i> Next week reports &amp; follow-up
                <small class="sub-text">{{ \App\Support\Fmt::date($nextMonday) }}</small>
            </h3>
            <a href="{{ route('teacher.reports.index') }}" class="btn light small">Open study reports</a>
        </div>
        @forelse ($reminders as $r)
            <div class="mini-item reminder-item">
                <span>
                    <b>{{ $r['class']->name }}</b>
                    <small>{{ $r['class']->subject->name ?? '' }}</small>
                    <small>
                        @if ($r['next'])
                            <span class="badge blue">Planned</span> {{ $r['next']->topic }}
                        @else
                            <span class="badge gray">Not planned</span> No lesson set for next week yet.
                        @endif
                    </small>
                    @if ($r['followUp'])
                        <small class="follow-up"><i class="fa-solid fa-arrow-turn-up"></i> Follow up: {{ $r['followUp']->follow_up }}</small>
                    @endif
                </span>
                <a href="{{ route('teacher.reports.show', ['schoolClass' => $r['class'], 'week' => 1]) }}" class="btn light small"><i class="fa-solid fa-pen"></i> Write report</a>
            </div>
        @empty
            <p class="sub-text">No classes assigned yet.</p>
        @endforelse
    </div>

    <div class="card">
        <div class="card-head">
            <h3><i class="fa-regular fa-calendar-check"></i> Today's Attendance</h3>
            <div class="card-actions">
                <a href="{{ route('teacher.attendance.tracker') }}" class="btn light small"><i class="fa-solid fa-chart-line"></i> Attendance Tracker</a>
                <a href="{{ route('teacher.attendance.index') }}" class="btn small"><i class="fa-solid fa-clipboard-check"></i> Open Attendance Sheet</a>
            </div>
        </div>
        <div class="attendance-stats">
            <div><span class="badge green">P</span> Present <b>{{ $attendanceSummary['P'] }}</b></div>
            <div><span class="badge orange">E</span> Permission <b>{{ $attendanceSummary['E'] }}</b></div>
            <div><span class="badge red">U</span> Absent (no permission) <b>{{ $attendanceSummary['U'] }}</b></div>
            <div><span class="badge gray">-</span> Not marked <b>{{ $attendanceSummary['unmarked'] }}</b></div>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <h3><i class="fa-solid fa-triangle-exclamation"></i> Attendance Watchlist
                <small class="sub-text">Last 30 days</small>
            </h3>
            <a href="{{ route('teacher.attendance.tracker') }}" class="btn light small">Open full tracker</a>
        </div>
        @forelse ($attendanceWatchlist as $item)
            <div class="mini-item">
                <span>
                    <b>{{ $item['student']->name }}</b>
                    <span class="badge blue">{{ $item['class']->name }}</span>
                    <small>{{ $item['student']->student_code }} &middot; {{ $item['absences'] }} absence(s) &middot; {{ $item['presentRate'] }}% present</small>
                </span>
                <a href="{{ route('teacher.attendance.student', ['student' => $item['student'], 'class' => $item['class']->id]) }}"
                   class="btn light small"><i class="fa-solid fa-clock-rotate-left"></i> History</a>
            </div>
        @empty
            <p class="sub-text">No unexcused absences recorded in the last 30 days.</p>
        @endforelse
    </div>

    <div class="card-head">
        <h3>Attendance by Class</h3>
    </div>
    <div class="attendance-grid gc-class-grid">
        @forelse ($attendanceByClass as $item)
            @php
                $c = $item['class'];
                $color = $c->color ?: '#4361EC';
                $icon = $c->icon ?: 'fa-solid fa-chalkboard-user';
                $total = $item['students_count'];
            @endphp
            <div class="card attendance-card gc-class-card"
                 data-class-url="{{ route('teacher.attendance.class', ['schoolClass' => $c, 'date' => now()->toDateString()]) }}">
                <div class="gc-banner" style="--gc: {{ $color }}">
                    <div class="gc-banner-text">
                        <h3>{{ $c->name }}</h3>
                        <p>{{ $c->subject->name ?? $c->code }}@if($c->section) &middot; {{ $c->section }}@endif</p>
                        <p>{{ $c->major?->name ?? ($c->room?->code ? 'Room '.$c->room->code : '') }}</p>
                    </div>
                    <i class="{{ $icon }} gc-banner-icon" aria-hidden="true"></i>
                </div>
                <div class="gc-card-body">
                    <div class="gc-meta">
                        <span class="sub-text"><i class="fa-solid fa-users"></i> {{ $total }} {{ $total === 1 ? 'student' : 'students' }}</span>
                        <a href="{{ route('teacher.attendance.class', ['schoolClass' => $c, 'date' => now()->toDateString()]) }}"
                           class="btn light small"><i class="fa-solid fa-pen"></i> Manage</a>
                    </div>
                    <div class="attendance-stats compact">
                        <div><span class="badge green">P</span> <b>{{ $item['summary']['P'] }}</b></div>
                        <div><span class="badge orange">E</span> <b>{{ $item['summary']['E'] }}</b></div>
                        <div><span class="badge red">U</span> <b>{{ $item['summary']['U'] }}</b></div>
                        <div><span class="badge gray">-</span> <b>{{ $item['summary']['unmarked'] }}</b></div>
                    </div>
                </div>
            </div>
        @empty
            <div class="card"><p class="sub-text">No classes assigned yet.</p></div>
        @endforelse
    </div>
@endsection
