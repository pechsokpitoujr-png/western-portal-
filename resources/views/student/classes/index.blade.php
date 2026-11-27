@extends('layouts.student')
@section('title', 'Class')
@section('heading', 'Class')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/student/class.css') }}">
@endpush

@section('content')
    <form method="GET" action="{{ route('student.classes.index') }}" class="toolbar">
        <div>
            <h3>My Classes</h3>
            <p class="muted">{{ $classes->count() }} {{ $classes->count() === 1 ? 'class' : 'classes' }}</p>
        </div>
        <input type="search" name="q" value="{{ $q }}" class="field" placeholder="Search class or teacher... (press Enter)">
    </form>

    <div class="class-grid">
        @forelse ($classes as $c)
            @php $n = $dueSoon[$c->id] ?? 0; @endphp
            <article class="class-card" style="--c: {{ $c->color }}">
                <a class="cc-banner" href="{{ route('student.classes.show', [$c->id, 'tab' => 'stream']) }}">
                    <i class="{{ $c->icon }}"></i>
                    <div><h3>{{ $c->name }}</h3><span>{{ $c->code }} &middot; {{ $c->section }}</span></div>
                </a>
                <div class="cc-body">
                    <p><i class="fa-solid fa-chalkboard-user"></i>{{ $c->teacher->name ?? 'No teacher yet' }}</p>
                    <p><i class="fa-solid fa-door-open"></i>{{ $c->room->code ?? '-' }}</p>
                    @if ($n)
                        <p class="due-soon"><i class="fa-regular fa-clock"></i>{{ $n }} due this week</p>
                    @else
                        <p><i class="fa-regular fa-circle-check"></i>Nothing due this week</p>
                    @endif
                </div>
                <div class="cc-actions">
                    <a href="{{ route('student.classes.show', [$c->id, 'tab' => 'stream']) }}"><i class="fa-regular fa-comment-dots"></i>Stream</a>
                    <a href="{{ route('student.classes.show', [$c->id, 'tab' => 'classwork']) }}"><i class="fa-solid fa-clipboard-list"></i>Classwork</a>
                    <a href="{{ route('student.classes.show', [$c->id, 'tab' => 'people']) }}"><i class="fa-solid fa-user-group"></i>People</a>
                </div>
            </article>
        @empty
            <div class="empty" style="grid-column:1/-1"><i class="fa-solid fa-magnifying-glass"></i>No class found.</div>
        @endforelse
    </div>
@endsection
