@extends('layouts.student')
@section('title', 'Academic & Grade')
@section('heading', 'Academic & Grade')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/student/grade.css') }}">
@endpush

@section('content')
    <div class="infor-cart three">
        <div class="total-cart"><div class="icon ic-blue"><i class="fa-solid fa-graduation-cap"></i></div>
            <div class="info"><h4>GPA (graded subjects)</h4><p>{{ $gpa !== null ? number_format($gpa, 2) : '-' }}</p></div></div>
        <div class="total-cart"><div class="icon ic-purple"><i class="fa-solid fa-book"></i></div>
            <div class="info"><h4>Subjects shown</h4><p>{{ $subjectCount }}</p></div></div>
        <div class="total-cart"><div class="icon ic-green"><i class="fa-solid fa-layer-group"></i></div>
            <div class="info"><h4>Grade cards</h4><p>{{ $cards->count() }}</p></div></div>
    </div>

    <form method="GET" action="{{ route('student.grades.index') }}" class="panel filters">
        <div class="filter-box">
            <label for="majorFilter">Academic / Major</label>
            <select id="majorFilter" name="major" class="select" onchange="this.form.submit()">
                <option value="all">All Academics</option>
                @foreach ($majorOptions as $m)
                    <option value="{{ $m }}" @selected($major === $m)>{{ $m }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-box">
            <label for="termFilter">Term</label>
            <select id="termFilter" name="term" class="select" onchange="this.form.submit()">
                <option value="all">All Terms</option>
                @foreach ($termOptions as $t)
                    <option value="{{ $t }}" @selected($term === $t)>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <a class="button button-soft" href="{{ route('student.grades.index') }}" style="text-decoration:none"><i class="fa-solid fa-rotate-left"></i>Reset</a>
    </form>

    @forelse ($cards as $c)
        <div class="panel grade-card">
            <div class="gc-head">
                <div><h3>{{ $c['major'] }}</h3><p>{{ $c['rows']->count() }} subjects</p></div>
                <div class="gc-badges">
                    <span class="badge badge-purple">{{ $c['term'] }}</span>
                    <span class="badge {{ $c['status'] === 'Completed' ? 'badge-green' : 'badge-orange' }}">{{ $c['status'] }}</span>
                </div>
            </div>

            <div class="gc-subject-grid">
                @foreach ($c['rows'] as $g)
                    @php
                        $scale = $g->scale;
                        $isPending = $g->total === null;
                        $parts = ['attendance' => 'Att.', 'assignment' => 'Asg.', 'midterm' => 'Mid.', 'final' => 'Final'];
                    @endphp
                    <article class="subject-card {{ $isPending ? 'is-pending' : '' }}">
                        <div class="sc-top">
                            <span class="sc-code">{{ $g->subject->code }}</span>
                            @if ($scale)
                                <span class="letter l-{{ substr($scale['letter'], 0, 1) }}">{{ $scale['letter'] }}</span>
                            @else
                                <span class="badge badge-gray">In progress</span>
                            @endif
                        </div>

                        <h4>{{ $g->subject->name }}</h4>
                        <p class="sc-teacher"><i class="fa-solid fa-chalkboard-user"></i>{{ $g->subject->teacher->name ?? '-' }}</p>

                        <div class="sc-breakdown">
                            @foreach ($parts as $key => $label)
                                <div>
                                    <span>{{ $label }}</span>
                                    <b class="{{ $g->{$key} === null ? 'pending' : '' }}">{{ $g->{$key} ?? '-' }}</b>
                                </div>
                            @endforeach
                        </div>

                        <div class="sc-bottom">
                            <div class="sc-total">Total <strong>{{ $g->total ?? '-' }}</strong><small>/100</small></div>
                            <div class="sc-bar"><span style="width: {{ $g->total ?? 0 }}%"></span></div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="gc-foot">
                <span>Average<strong>{{ $c['complete'] && $c['avg'] !== null ? number_format($c['avg'], 1) : '-' }}</strong></span>
                <span>Term GPA<strong>{{ $c['complete'] && $c['gpa'] !== null ? number_format($c['gpa'], 2) : 'Pending' }}</strong></span>
            </div>
        </div>
    @empty
        <div class="panel"><div class="empty"><i class="fa-solid fa-folder-open"></i>No grades found for this filter.</div></div>
    @endforelse

    <p class="scale">Grade scale: A 85-100 (4.0) &middot; B+ 80-84 (3.5) &middot; B 70-79 (3.0) &middot; C+ 65-69 (2.5) &middot; C 50-64 (2.0) &middot; F below 50 (0). Total = Attendance 10 + Assignment 20 + Midterm 30 + Final 40.</p>
@endsection
