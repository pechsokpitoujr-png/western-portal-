@extends('layouts.student')
@section('title', 'Class Schedule')
@section('heading', 'Class Schedule')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/student/schedule.css') }}">
@endpush

@php
    $names = [1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun'];
    $full  = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];
    $first = $days[1]['date'];
    $last  = $days[7]['date'];
    $sel   = $days[$selected];
    $sub   = $week === 0 ? 'This week' : ($week === 1 ? 'Next week' : ($week === -1 ? 'Last week' : ($week > 0 ? $week . ' weeks ahead' : abs($week) . ' weeks ago')));
@endphp

@section('content')
    <div class="week-bar">
        <div>
            <h3>{{ \App\Support\Fmt::short($first) }} - {{ \App\Support\Fmt::short($last) }}, {{ $last->year }}</h3>
            <p class="muted">{{ $sub }}</p>
        </div>
        <div class="week-nav">
            <a class="button button-soft" href="{{ route('student.schedule.index', ['week' => $week - 1, 'day' => $selected]) }}" style="text-decoration:none"><i class="fa-solid fa-chevron-left"></i>Previous</a>
            <a class="button button-soft" href="{{ route('student.schedule.index') }}" style="text-decoration:none">This week</a>
            <a class="button button-soft" href="{{ route('student.schedule.index', ['week' => $week + 1, 'day' => $selected]) }}" style="text-decoration:none">Next<i class="fa-solid fa-chevron-right"></i></a>
        </div>
    </div>

    <div class="day-tabs">
        @foreach ($days as $d)
            @php $n = count($d['items']); $isToday = $d['date']->isSameDay($today); @endphp
            <a class="day-tab {{ $d['day'] === $selected ? 'active' : '' }} {{ $isToday ? 'today' : '' }}"
               href="{{ route('student.schedule.index', ['week' => $week, 'day' => $d['day']]) }}" style="text-decoration:none">
                @if (collect($d['items'])->contains(fn ($i) => $i['status'] === 'cancelled'))<i class="flag" title="Class cancelled"></i>@endif
                <small>{{ $names[$d['day']] }}</small>
                <strong>{{ $d['date']->day }}</strong>
                <span>{{ $n ? $n . ($n === 1 ? ' class' : ' classes') : 'No class' }}</span>
            </a>
        @endforeach
    </div>

    <div class="panel">
        <div class="day-head">
            <h3>{{ $full[$selected] }}, {{ \App\Support\Fmt::short($sel['date']) }}</h3>
            @if ($sel['date']->isSameDay($today))<span class="badge badge-blue">Today</span>@endif
        </div>

        @if ($sel['holiday'])
            <div class="holiday-banner"><i class="fa-solid fa-umbrella-beach"></i>{{ $sel['holiday']->name }} - the university is closed.</div>
        @endif

        @forelse ($sel['items'] as $it)
            @php
                $isDay = $sel['date']->isSameDay($today);
                $past = $it['status'] === 'normal' && ($sel['date']->lt($today) || ($isDay && $nowTime > $it['end']));
                $now  = $it['status'] === 'normal' && $isDay && $nowTime >= $it['start'] && $nowTime < $it['end'];
            @endphp
            <div class="session {{ $it['status'] }} {{ $past ? 'past' : '' }}" style="--c: {{ $it['class']->color }}">
                <div class="s-time"><strong>{{ \App\Support\Fmt::time($it['start']) }}</strong><small>to {{ \App\Support\Fmt::time($it['end']) }}</small></div>
                <div class="s-info">
                    <div>
                        <h4>{{ $it['class']->name }}</h4>
                        <p>{{ $it['class']->teacher->name ?? '' }} &middot; {{ $it['room'] }}</p>
                        @if ($it['note'])<p class="s-note">{{ $it['note'] }}</p>@endif
                    </div>
                </div>
                @if ($it['status'] === 'cancelled')<span class="badge badge-red"><i class="fa-solid fa-ban"></i>Cancelled</span>
                @elseif ($it['status'] === 'holiday')<span class="badge badge-orange">Holiday</span>
                @elseif ($it['status'] === 'makeup')<span class="badge badge-green"><i class="fa-solid fa-rotate"></i>Makeup class</span>
                @elseif ($now)<span class="badge badge-blue">Now</span>
                @elseif ($past)<span class="badge badge-gray">Finished</span>@endif
            </div>
        @empty
            <div class="empty"><i class="fa-regular fa-calendar-check"></i>No classes on this day.</div>
        @endforelse
    </div>

    <h3 class="section-title">Week overview</h3>
    <div class="week-grid">
        @foreach ($days as $d)
            <div class="wg-col {{ $d['date']->isSameDay($today) ? 'today' : '' }}">
                <h5>{{ $names[$d['day']] }} {{ $d['date']->day }}</h5>
                @forelse ($d['items'] as $it)
                    <span class="chip {{ in_array($it['status'], ['cancelled', 'holiday']) ? $it['status'] : '' }}" style="--c: {{ $it['class']->color }}">
                        {{ str_replace(' Class', '', $it['class']->name) }}
                        <small>{{ \App\Support\Fmt::time($it['start']) }}{{ $it['status'] === 'makeup' ? ' (makeup)' : '' }}</small>
                    </span>
                @empty
                    <p class="wg-empty">No class</p>
                @endforelse
            </div>
        @endforeach
    </div>
@endsection
