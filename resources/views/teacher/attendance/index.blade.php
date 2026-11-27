@extends('layouts.teacher')
@section('title', 'Attendance')

@section('content')
    <div class="card">
        <div class="card-head">
            <h3><i class="fa-solid fa-clipboard-check"></i> Attendance by Class</h3>
            <form method="GET" action="{{ route('teacher.attendance.index') }}" class="tools">
                <input type="date" name="date" value="{{ $date }}" aria-label="Date">
                <input type="search" id="class-search" class="search" placeholder="Search class or student..." aria-label="Search class or student">
                <button type="submit" class="btn small">View</button>
            </form>
        </div>

        <div class="attendance-stats">
            <div><span class="badge green">P</span> Present <b>{{ $totals['P'] }}</b></div>
            <div><span class="badge orange">E</span> Permission <b>{{ $totals['E'] }}</b></div>
            <div><span class="badge red">U</span> Absent (no permission) <b>{{ $totals['U'] }}</b></div>
            <div><span class="badge gray">-</span> Not marked <b>{{ $totals['unmarked'] }}</b></div>
        </div>

        <p class="note">
            Every class has its own card with all of its students. Choose <b>P</b> = Present,
            <b>E</b> = Permission or <b>U</b> = Absent without permission for <b>{{ $date }}</b>,
            then press <b>Save</b> on that class card. Click a card to open its full class page.
        </p>
    </div>

    <div class="attendance-grid" id="attendance-grid">
        @forelse ($cards as $card)
            @php $c = $card['class']; @endphp
            <div class="card attendance-card {{ $focusClassId === $c->id ? 'focused' : '' }}"
                 id="class-{{ $c->id }}"
                 data-class-url="{{ route('teacher.attendance.class', ['schoolClass' => $c, 'date' => $date]) }}"
                 data-class-name="{{ $c->name }} {{ $card['students']->pluck('name')->join(' ') }}">
                <div class="card-head">
                    <div>
                        <h3>{{ $c->name }}</h3>
                        <div class="sub-text">
                            {{ $c->subject->name ?? $c->code }}
                            &middot; Room {{ $c->room->code ?? '-' }}
                        </div>
                    </div>
                    <div class="card-actions">
                        <span class="badge blue">{{ $card['students']->count() }} students</span>
                        <a href="{{ route('teacher.attendance.class', ['schoolClass' => $c, 'date' => $date]) }}"
                           class="btn light small"><i class="fa-solid fa-arrow-up-right-from-square"></i> Open</a>
                    </div>
                </div>

                <div class="attendance-stats compact">
                    <div><span class="badge green">P</span> <b>{{ $card['summary']['P'] }}</b></div>
                    <div><span class="badge orange">E</span> <b>{{ $card['summary']['E'] }}</b></div>
                    <div><span class="badge red">U</span> <b>{{ $card['summary']['U'] }}</b></div>
                    <div><span class="badge gray">-</span> <b>{{ $card['unmarked'] }}</b></div>
                </div>

                @if ($card['students']->isEmpty())
                    <p class="sub-text">No students are enrolled in this class yet.</p>
                @else
                    <form method="POST" action="{{ route('teacher.attendance.store') }}">
                        @csrf
                        <input type="hidden" name="school_class_id" value="{{ $c->id }}">
                        <input type="hidden" name="date" value="{{ $date }}">

                        <div class="roster attendance-roster">
                            @foreach ($card['students'] as $student)
                                @php $current = $card['records']->get($student->id)?->status; @endphp
                                <div class="roster-row">
                                    <span class="roster-student">
                                        <b>{{ $student->name }}</b>
                                        <small>{{ $student->student_code }}</small>
                                    </span>
                                    <select name="statuses[{{ $student->id }}]" class="status-select"
                                            aria-label="Attendance status for {{ $student->name }}">
                                        <option value="" @selected(!$current)>Not marked</option>
                                        @foreach ($statuses as $code => $label)
                                            <option value="{{ $code }}" @selected($current === $code)>{{ $code }} - {{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endforeach
                        </div>

                        <div class="attendance-actions">
                            <button type="button" class="btn light small mark-all">Mark all Present</button>
                            <button type="submit" class="btn small"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                        </div>
                    </form>
                @endif
            </div>
        @empty
            <div class="card">
                <p class="sub-text">No classes are assigned to you yet.</p>
            </div>
        @endforelse
    </div>
@endsection

@push('scripts')
    <script>
        // "Mark all Present" only changes the card the button is inside.
        document.querySelectorAll('.attendance-card .mark-all').forEach(function (button) {
            button.addEventListener('click', function () {
                button.closest('form').querySelectorAll('.status-select').forEach(function (select) {
                    select.value = 'P';
                });
            });
        });

        // Live search just hides the cards that do not match.
        document.getElementById('class-search')?.addEventListener('input', function () {
            var term = this.value.trim().toLowerCase();
            document.querySelectorAll('#attendance-grid .attendance-card').forEach(function (card) {
                card.hidden = card.dataset.className.toLowerCase().indexOf(term) === -1;
            });
        });

        @if ($focusClassId)
            document.getElementById('class-{{ $focusClassId }}')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        @endif
    </script>
@endpush
