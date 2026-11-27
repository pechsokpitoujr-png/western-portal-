@extends('layouts.teacher')
@section('title', 'Student Grades')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/teacher/grade.css') }}">
@endpush

@section('content')
    @if ($errors->any())
        <div class="grade-alert">
            @foreach ($errors->all() as $error) <div>{{ $error }}</div> @endforeach
        </div>
    @endif

    <div class="card grade-index-bar">
        <div class="card-head">
            <h3><i class="fa-solid fa-chart-simple"></i> Grades by Class</h3>
            <input type="search" id="grade-search" class="search" placeholder="Search class or student..." aria-label="Search class or student">
        </div>
        <p class="note">Open a class to enter grades for its students.</p>
    </div>

    <div class="class-grid gc-class-grid" id="grade-grid">
        @forelse ($cards as $card)
            @php
                $c = $card['class'];
                $color = $c->color ?: '#4361EC';
                $icon = $c->icon ?: 'fa-solid fa-chalkboard-user';
            @endphp
            <div class="card gc-class-card grade-class-card"
                 data-class-name="{{ $c->name }} {{ $c->subject->name ?? '' }} {{ $c->students->pluck('name')->join(' ') }}">
                <div class="gc-banner" style="--gc: {{ $color }}">
                    <div class="gc-banner-text">
                        <h3>{{ $c->name }}</h3>
                        <p>{{ $c->subject->name ?? $c->code }}@if ($c->section) &middot; {{ $c->section }}@endif</p>
                        <p>{{ $c->major->name ?? ($c->room->code ? 'Room ' . $c->room->code : '') }}</p>
                    </div>
                    <i class="{{ $icon }} gc-banner-icon" aria-hidden="true"></i>
                </div>
                <div class="gc-card-body">
                    <div class="gc-meta">
                        <span class="sub-text"><i class="fa-solid fa-users"></i> {{ $card['total'] }} students</span>
                        <span class="sub-text"><i class="fa-solid fa-circle-check"></i> {{ $card['completed'] }}/{{ $card['total'] }} graded</span>
                    </div>
                    <div class="progress {{ $card['percent'] === 100 ? 'done' : '' }}"><span style="width: {{ $card['percent'] }}%"></span></div>
                    <div class="gc-meta">
                        <span class="sub-text"><i class="fa-solid fa-chart-line"></i> Average {{ $card['average'] !== null ? number_format($card['average'], 1) : '-' }}</span>
                    </div>
                    <a class="btn small" href="{{ route('teacher.grades.class', $c) }}" style="text-decoration:none;align-self:flex-start">
                        <i class="fa-solid fa-arrow-right"></i> Open grades
                    </a>
                </div>
            </div>
        @empty
            <p class="sub-text">No classes with grades yet. Link a subject to a class (admin &rarr; Classes) and enroll students.</p>
        @endforelse
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('grade-search')?.addEventListener('input', function () {
            var term = this.value.trim().toLowerCase();
            document.querySelectorAll('#grade-grid .grade-class-card').forEach(function (card) {
                card.hidden = card.dataset.className.toLowerCase().indexOf(term) === -1;
            });
        });
    </script>
@endpush
