@extends('layouts.teacher')
@section('title', 'Attendance Tracker')

@section('content')
    <div class="card">
        <div class="card-head">
            <div>
                <a href="{{ route('teacher.attendance.index') }}" class="back-link">
                    <i class="fa-solid fa-arrow-left"></i> Attendance sheet
                </a>
                <h3><i class="fa-solid fa-chart-line"></i> Attendance Tracker</h3>
                <div class="sub-text">
                    {{ \Carbon\Carbon::parse($from)->format('M j, Y') }} - {{ \Carbon\Carbon::parse($to)->format('M j, Y') }}
                </div>
            </div>
            <form method="GET" action="{{ route('teacher.attendance.tracker') }}" class="tools">
                <select name="class" aria-label="Class">
                    <option value="">All classes</option>
                    @foreach ($classes as $c)
                        <option value="{{ $c->id }}" @selected($classId === $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                <input type="date" name="from" value="{{ $from }}" aria-label="From">
                <input type="date" name="to" value="{{ $to }}" aria-label="To">
                <button type="submit" class="btn small">View</button>
            </form>
        </div>

        <div class="attendance-stats">
            <div><span class="badge blue">{{ $totals['students'] }}</span> Students tracked</div>
            <div><span class="badge gray">{{ $totals['marked'] }}</span> Marked</div>
            <div><span class="badge green">{{ $totals['P'] }}</span> Present</div>
            <div><span class="badge orange">{{ $totals['E'] }}</span> Permission</div>
            <div><span class="badge red">{{ $totals['U'] }}</span> Absent</div>
            <div><b>{{ $totals['presentRate'] }}%</b> Present rate</div>
        </div>

        <p class="note">
            Students with more unexcused absences are shown first. <b>Present rate</b> counts only
            <b>P</b> records out of all marked days; <b>E</b> = permission, <b>U</b> = absent without permission.
            Open a student's history to see every previous record.
        </p>

        <div class="table-container">
            <table>
                <thead>
                <tr>
                    <th>Class</th>
                    <th>Student ID</th>
                    <th>Name</th>
                    <th>Marked</th>
                    <th>P</th>
                    <th>E</th>
                    <th>U</th>
                    <th>Present rate</th>
                    <th>Last status</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @forelse ($rows as $row)
                    @php
                        $latest = $row['latest']?->status;
                        $latestBadge = match ($latest) {
                            'P' => 'green', 'E' => 'orange', 'U' => 'red', default => 'gray',
                        };
                    @endphp
                    <tr>
                        <td>{{ $row['class']->name }}</td>
                        <td>{{ $row['student']->student_code }}</td>
                        <td>{{ $row['student']->name }}</td>
                        <td>{{ $row['marked'] }}</td>
                        <td><span class="badge green">{{ $row['counts']['P'] }}</span></td>
                        <td><span class="badge orange">{{ $row['counts']['E'] }}</span></td>
                        <td><span class="badge red">{{ $row['counts']['U'] }}</span></td>
                        <td>
                            <div class="rate-cell">
                                <span>{{ $row['presentRate'] }}%</span>
                                <div class="progress"><span style="width: {{ $row['presentRate'] }}%"></span></div>
                            </div>
                        </td>
                        <td>
                            <span class="badge {{ $latestBadge }}">{{ $latest ?? '-' }}</span>
                            @if ($row['latest'])
                                <small class="sub-text">{{ $row['latest']->date->format('M j') }}</small>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('teacher.attendance.student', ['student' => $row['student'], 'class' => $row['class']->id]) }}"
                               class="btn light small"><i class="fa-solid fa-clock-rotate-left"></i> History</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="empty-row">No attendance records in this date range.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
