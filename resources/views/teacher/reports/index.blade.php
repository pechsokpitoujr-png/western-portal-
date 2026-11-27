@extends('layouts.teacher')
@section('title', 'Study Report')

@section('content')
    <div class="infor-cart">
        <div class="total-cart students"><div class="icon"><i class="fa-solid fa-users"></i></div>
            <div class="info"><h4>Total Students</h4><p>{{ $totalStudents }}</p></div></div>
        <div class="total-cart class"><div class="icon"><i class="fa-solid fa-school"></i></div>
            <div class="info"><h4>Total Classes</h4><p>{{ $classes->count() }}</p></div></div>
        <div class="total-cart sub"><div class="icon"><i class="fa-solid fa-file-lines"></i></div>
            <div class="info"><h4>Reports Written</h4><p>{{ $totalReports }}</p></div></div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h3>Study Reports</h3>
                <div class="sub-text">Open a course to write this week's teaching report and review what you taught before.</div>
            </div>
        </div>

        <div class="course-grid report-grid">
            @forelse ($classes as $c)
                @php
                    $rows = $lessons->get($c->id, collect());
                    $latest = $rows->first();
                @endphp
                <a class="card course-card report-card" href="{{ route('teacher.reports.show', $c) }}">
                    <div class="card-head" style="margin:0">
                        <h3>{{ $c->subject->name ?? $c->name }}</h3>
                        <span class="badge {{ $c->course_status === 'Finished' ? 'green' : 'blue' }}">{{ $c->course_status }}</span>
                    </div>
                    <div class="sub-text">{{ $c->major->name ?? '' }} &middot; {{ $c->name }}</div>
                    <div class="progress {{ $c->progress >= 100 ? 'done' : '' }}"><span style="width: {{ $c->progress }}%"></span></div>
                    <small>{{ $c->lessons_done }} of {{ $c->lessons_total }} lessons completed ({{ $c->progress }}%)</small>

                    <div class="report-latest">
                        <b><i class="fa-regular fa-calendar-days"></i> Latest teaching report</b>
                        @if ($latest)
                            <div class="mini-item">
                                <span>
                                    <b>{{ \App\Support\Fmt::date($latest->week_start) }}</b>
                                    <small>{{ $latest->topic }}</small>
                                </span>
                                <span class="badge {{ $latest->is_done ? 'green' : 'gray' }}">{{ $latest->is_done ? 'Done' : 'Planned' }}</span>
                            </div>
                        @else
                            <p class="sub-text">No report written yet.</p>
                        @endif
                    </div>

                    <span class="report-open">Open reports <i class="fa-solid fa-arrow-right"></i></span>
                </a>
            @empty
                <p class="sub-text">No courses yet.</p>
            @endforelse
        </div>
    </div>
@endsection
