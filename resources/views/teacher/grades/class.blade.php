@extends('layouts.teacher')
@section('title', $class->name . ' - Grades')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/teacher/grade.css') }}">
@endpush

@section('content')
    @php
        $scoreParts = [
            ['key' => 'attendance', 'label' => 'Att.', 'max' => 10],
            ['key' => 'assignment', 'label' => 'Asg.', 'max' => 20],
            ['key' => 'midterm',    'label' => 'Mid.', 'max' => 30],
            ['key' => 'final',      'label' => 'Final', 'max' => 40],
        ];
    @endphp

    <div class="card grade-detail-card">
        <div class="card-head">
            <div>
                <a href="{{ route('teacher.grades.index') }}" class="back-link"><i class="fa-solid fa-arrow-left"></i> All classes</a>
                <h3><i class="fa-solid fa-chart-simple"></i> {{ $class->name }}
                    <span class="badge blue">{{ $summary['total'] }} students</span>
                </h3>
                <div class="sub-text">
                    {{ $class->subject->name ?? $class->code }} &middot; Room {{ $class->room->code ?? '-' }} &middot; {{ $term }}
                </div>
            </div>
            <select aria-label="Switch class" onchange="if (this.value) window.location.href = this.value">
                @foreach ($classes as $c)
                    <option value="{{ route('teacher.grades.class', $c) }}" @selected($c->id === $class->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="attendance-stats">
            <div><span class="badge green">Done</span> <b>{{ $summary['completed'] }}</b></div>
            <div><span class="badge orange">Pending</span> <b>{{ $summary['pending'] }}</b></div>
            <div><span class="badge gray">Average</span> <b>{{ $summary['average'] !== null ? number_format($summary['average'], 1) : '-' }}</b></div>
        </div>

        @if ($errors->any())
            <div class="grade-alert">
                @foreach ($errors->all() as $error) <div>{{ $error }}</div> @endforeach
            </div>
        @endif

        <p class="note">
            All students in <b>{{ $class->name }}</b> for <b>{{ $term }}</b>.
            Enter Attendance /10, Assignment /20, Midterm /30 and Final /40, then press <b>Save class grades</b>.
            The total and letter grade update as you type.
        </p>

        @if ($rows->isEmpty())
            <p class="sub-text">No students are enrolled in this class yet.</p>
        @else
            <form method="POST" action="{{ route('teacher.grades.save-class') }}" data-class-form>
                @csrf
                <input type="hidden" name="school_class_id" value="{{ $class->id }}">

                <div class="grade-roster">
                    @foreach ($rows as $row)
                        @php
                            $student = $row['student'];
                            $g = $row['grade'];
                            $scale = $g->scale;
                            $letterKey = $scale ? strtolower(substr($scale['letter'], 0, 1)) : '';
                            $initials = collect(preg_split('/\s+/', trim($student->name)))
                                ->filter()->take(2)
                                ->map(fn ($word) => strtoupper(substr($word, 0, 1)))->implode('');
                        @endphp
                        <div class="grade-roster-row" data-grade-row>
                            <div class="gr-student">
                                <span class="gr-avatar">{{ $initials }}</span>
                                <div>
                                    <b>{{ $student->name }}</b>
                                    <small>{{ $student->student_code }}</small>
                                </div>
                            </div>

                            <div class="gr-scores">
                                @foreach ($scoreParts as $part)
                                    <label class="gr-score">
                                        <span>{{ $part['label'] }}</span>
                                        <span class="gr-input-wrap">
                                            <input type="number"
                                                   name="scores[{{ $g->id }}][{{ $part['key'] }}]"
                                                   min="0" max="{{ $part['max'] }}"
                                                   value="{{ old('scores.' . $g->id . '.' . $part['key'], $g->{$part['key']}) }}"
                                                   data-grade-part data-max="{{ $part['max'] }}" inputmode="numeric">
                                            <em>/{{ $part['max'] }}</em>
                                        </span>
                                    </label>
                                @endforeach
                            </div>

                            <div class="gr-result">
                                <span class="gr-total" data-grade-total>{{ $g->total ?? '—' }}</span>
                                <span class="gr-letter {{ $letterKey ? 'l-' . $letterKey : '' }}" data-grade-letter>{{ $scale['letter'] ?? '—' }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="grade-class-actions">
                    <span class="gr-state" data-save-state hidden>Unsaved changes</span>
                    <button class="btn small" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save class grades</button>
                </div>
            </form>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function gradeFor(total) {
                if (total >= 85) return { letter: 'A', key: 'a' };
                if (total >= 80) return { letter: 'B+', key: 'b' };
                if (total >= 70) return { letter: 'B', key: 'b' };
                if (total >= 65) return { letter: 'C+', key: 'c' };
                if (total >= 50) return { letter: 'C', key: 'c' };
                return { letter: 'F', key: 'f' };
            }

            document.querySelectorAll('[data-grade-row]').forEach(function (row) {
                var inputs = Array.prototype.slice.call(row.querySelectorAll('[data-grade-part]'));
                var totalEl = row.querySelector('[data-grade-total]');
                var letterEl = row.querySelector('[data-grade-letter]');
                var form = row.closest('form');
                var stateEl = form.querySelector('[data-save-state]');

                function refresh() {
                    var raw = inputs.map(function (input) { return input.value.trim(); });

                    if (raw.some(function (value) { return value === ''; })) {
                        totalEl.textContent = '\u2014';
                        letterEl.textContent = '\u2014';
                        letterEl.className = 'gr-letter';
                        return;
                    }

                    var total = inputs.reduce(function (sum, input, index) {
                        var value = Math.min(Number(raw[index]), Number(input.dataset.max));
                        return sum + (isNaN(value) ? 0 : Math.max(0, value));
                    }, 0);

                    var info = gradeFor(total);
                    totalEl.textContent = total;
                    letterEl.textContent = info.letter;
                    letterEl.className = 'gr-letter l-' + info.key;
                }

                inputs.forEach(function (input) {
                    input.addEventListener('input', function () {
                        refresh();
                        form.classList.add('is-dirty');
                        stateEl.hidden = false;
                    });
                });
            });
        });
    </script>
@endpush
