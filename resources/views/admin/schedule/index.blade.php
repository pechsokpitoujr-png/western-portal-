@extends('layouts.admin')
@section('title', 'Schedule')
@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin/schedule.css') }}">
@endsection

@section('body')
<main>
    <div class="header">
        <h2>Schedule</h2>
        <div class="right-side"><div class="account">{{ auth()->user()->name }}</div></div>
    </div>

    @include('partials.flash')

    <div class="container">
        @include('admin.partials.stat-cards')
    </div>

    <div class="class-cart">
        <div class="class-container">
            <div class="content">
                <div class="header-cart">
                    <div class="name"><i class="fa-regular fa-rectangle-list"></i> <span>Class Schedule</span></div>
                    <div class="function">
                        <form method="GET" action="{{ route('admin.schedule.index') }}" class="input select">
                            <select name="class" onchange="this.form.submit()">
                                <option value="">All Classes</option>
                                @foreach ($classes as $c)
                                    <option value="{{ $c->id }}" @selected($classId == $c->id)>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </form>
                        <button type="button" onclick="location.href='{{ route('admin.changes.index') }}'"><i class="fa-solid fa-calendar-xmark"></i> Changes &amp; Holidays</button>
                        <button type="button" onclick="location.href='{{ route('admin.schedule.create') }}'"><i class="fa-solid fa-plus"></i> Add Schedule</button>
                    </div>
                </div>

                <div class="tbl-class timetable-wrap">
                    <table class="timetable">
                        <thead>
                        <tr>
                            <th class="time-col">Time</th>
                            @foreach (\App\Models\Schedule::DAYS as $name)
                                <th>{{ $name }}</th>
                            @endforeach
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($slots as $slotName => $slot)
                            <tr>
                                <td class="time-col">{{ $slotName }}</td>
                                @foreach (\App\Models\Schedule::DAYS as $day => $_)
                                    <td>
                                        @foreach ($grid[$slotName][$day] as $s)
                                            <div class="slot" style="--c: {{ $s->schoolClass->color }}">
                                                <span class="sub">{{ $s->schoolClass->name }}</span>
                                                <span class="meta">
                                                    {{ \App\Support\Fmt::time($s->start_time) }} - {{ \App\Support\Fmt::time($s->end_time) }}
                                                    &middot; {{ $s->room->code ?? '' }}
                                                    <form method="POST" action="{{ route('admin.schedule.destroy', $s) }}" data-confirm="Remove this schedule?">
                                                        @csrf @method('DELETE')
                                                        <button class="x" title="Remove"><i class="fa-solid fa-xmark"></i></button>
                                                    </form>
                                                </span>
                                            </div>
                                        @endforeach
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
