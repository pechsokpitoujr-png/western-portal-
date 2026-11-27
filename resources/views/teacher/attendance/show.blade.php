@extends('layouts.teacher')
@section('title', $class->name . ' - Attendance')

@section('content')
    <div class="card">
        <div class="card-head">
            <div>
                <a href="{{ route('teacher.attendance.index', ['date' => $date]) }}" class="back-link">
                    <i class="fa-solid fa-arrow-left"></i> All classes
                </a>
                <h3><i class="fa-solid fa-clipboard-check"></i> {{ $class->name }}
                    <span class="badge blue">{{ $students->count() }} students</span>
                </h3>
                <div class="sub-text">
                    {{ $class->subject->name ?? $class->code }} &middot; Room {{ $class->room->code ?? '-' }}
                </div>
            </div>
            <form method="GET" action="{{ route('teacher.attendance.class', $class) }}" class="tools">
                <select name="class-switch" aria-label="Class" onchange="if (this.value) window.location.href = this.value">
                    @foreach ($classes as $c)
                        <option value="{{ route('teacher.attendance.class', ['schoolClass' => $c, 'date' => $date]) }}"
                                @selected($c->id === $class->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                <input type="date" name="date" value="{{ $date }}" aria-label="Date">
                <button type="submit" class="btn small">View</button>
            </form>
        </div>

        <div class="attendance-stats">
            <div><span class="badge green">P</span> Present <b>{{ $summary['P'] }}</b></div>
            <div><span class="badge orange">E</span> Permission <b>{{ $summary['E'] }}</b></div>
            <div><span class="badge red">U</span> Absent (no permission) <b>{{ $summary['U'] }}</b></div>
            <div><span class="badge gray">-</span> Not marked <b>{{ $unmarked }}</b></div>
        </div>

        <p class="note">
            All students in <b>{{ $class->name }}</b> for <b>{{ $date }}</b>.
            Choose <b>P</b> = Present, <b>E</b> = Permission or <b>U</b> = Absent without permission,
            then press <b>Save Attendance</b>.
        </p>

        <form method="POST" action="{{ route('teacher.attendance.store') }}" id="attendance-form">
            @csrf
            <input type="hidden" name="school_class_id" value="{{ $class->id }}">
            <input type="hidden" name="date" value="{{ $date }}">

            <div class="table-container">
                <table>
                    <thead>
                        <tr><th>#</th><th>Student ID</th><th>Name</th><th>Email</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($students as $i => $student)
                            @php $current = $records->get($student->id)?->status; @endphp
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $student->student_code }}</td>
                                <td>{{ $student->name }}</td>
                                <td>{{ $student->email }}</td>
                                <td>
                                    <select name="statuses[{{ $student->id }}]" class="status-select"
                                            aria-label="Attendance status for {{ $student->name }}">
                                        <option value="" @selected(!$current)>Not marked</option>
                                        @foreach ($statuses as $code => $label)
                                            <option value="{{ $code }}" @selected($current === $code)>{{ $code }} - {{ $label }}</option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty-row">No students are enrolled in this class yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="attendance-actions">
                <a href="{{ route('teacher.attendance.index', ['date' => $date]) }}" class="btn light small">Back to classes</a>
                <button type="button" class="btn light small" id="mark-all-present">Mark all Present</button>
                <button type="submit" class="btn small"><i class="fa-solid fa-floppy-disk"></i> Save Attendance</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('mark-all-present')?.addEventListener('click', function () {
            document.querySelectorAll('#attendance-form .status-select').forEach(function (select) {
                select.value = 'P';
            });
        });
    </script>
@endpush
