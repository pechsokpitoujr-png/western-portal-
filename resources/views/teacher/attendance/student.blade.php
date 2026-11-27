@extends('layouts.teacher')
@section('title', $student->name . ' - Attendance History')

@section('content')
    <div class="card">
        <div class="card-head">
            <div>
                <a href="{{ route('teacher.attendance.tracker') }}" class="back-link">
                    <i class="fa-solid fa-arrow-left"></i> Attendance tracker
                </a>
                <h3><i class="fa-solid fa-clock-rotate-left"></i> {{ $student->name }}</h3>
                <div class="sub-text">{{ $student->student_code }} &middot; {{ $student->email }}</div>
            </div>
            <form method="GET" action="{{ route('teacher.attendance.student', $student) }}" class="tools">
                <select name="class" aria-label="Class" onchange="if (this.value) this.form.submit()">
                    <option value="">All my classes</option>
                    @foreach ($classes as $c)
                        <option value="{{ $c->id }}" @selected($classId === $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn small">View</button>
            </form>
        </div>

        <div class="attendance-stats">
            <div><span class="badge gray">{{ $marked }}</span> Marked days</div>
            <div><span class="badge green">{{ $counts['P'] }}</span> Present</div>
            <div><span class="badge orange">{{ $counts['E'] }}</span> Permission</div>
            <div><span class="badge red">{{ $counts['U'] }}</span> Absent</div>
            <div><b>{{ $presentRate }}%</b> Present rate</div>
        </div>

        <p class="note">
            Every previous attendance record for this student in your classes, newest first.
            <b>P</b> = Present, <b>E</b> = Permission, <b>U</b> = Absent without permission.
        </p>

        <div class="table-container">
            <table>
                <thead>
                <tr><th>Date</th><th>Class</th><th>Status</th><th>Recorded by</th></tr>
                </thead>
                <tbody>
                @forelse ($records as $record)
                    @php
                        $status = $record->status;
                        $badge = match ($status) {
                            'P' => 'green', 'E' => 'orange', 'U' => 'red', default => 'gray',
                        };
                    @endphp
                    <tr>
                        <td>{{ $record->date->format('D, M j, Y') }}</td>
                        <td>{{ $record->schoolClass->name }}</td>
                        <td>
                            <span class="badge {{ $badge }}">{{ $status }}</span>
                            {{ \App\Models\Attendance::STATUSES[$status] ?? '' }}
                        </td>
                        <td>{{ $record->recorder->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty-row">No attendance records found yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
