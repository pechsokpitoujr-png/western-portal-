@extends('layouts.teacher')
@section('title', 'My Classes')

@section('content')
    <div class="class-grid gc-class-grid">
        @forelse ($classes as $c)
            @php
                $color = $c->color ?: '#4361EC';
                $icon = $c->icon ?: 'fa-solid fa-chalkboard-user';
            @endphp
            <div class="card gc-class-card">
                <div class="gc-banner" style="--gc: {{ $color }}">
                    <div class="gc-banner-text">
                        <h3>{{ $c->name }}</h3>
                        <p>{{ $c->subject->name ?? $c->code }}@if($c->section) &middot; {{ $c->section }}@endif</p>
                        <p>{{ $c->major->name ?? ($c->room->code ? 'Room '.$c->room->code : '') }}</p>
                    </div>
                    <i class="{{ $icon }} gc-banner-icon" aria-hidden="true"></i>
                </div>
                <div class="gc-card-body">
                    <div class="gc-meta">
                        <span class="sub-text"><i class="fa-solid fa-users"></i> {{ $c->students_count }} {{ $c->students_count === 1 ? 'student' : 'students' }}</span>
                        <span class="sub-text"><i class="fa-solid fa-door-open"></i> Room {{ $c->room->code ?? '-' }}</span>
                    </div>
                    <a class="btn small" href="{{ route('teacher.myclasses.show', $c) }}" style="text-decoration:none;align-self:flex-start">Open class</a>
                </div>
            </div>
        @empty
            <p class="sub-text">No classes assigned yet.</p>
        @endforelse
    </div>
@endsection
