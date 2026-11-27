@extends('layouts.teacher')
@section('title', 'Class Schedule')

@section('content')
    <div class="card">
        <div class="card-head"><h3>Today's reminder &middot; {{ now()->format('l') }}</h3></div>
        <div class="reminder">
            @forelse ($today as $s)
                <div><b>{{ \App\Support\Fmt::time($s->start_time) }} - {{ \App\Support\Fmt::time($s->end_time) }}</b><br>{{ $s->schoolClass->name }} &middot; Room {{ $s->room->code ?? '-' }}</div>
            @empty
                <div>No classes today.</div>
            @endforelse
        </div>
    </div>

    <div class="card">
        <div class="card-head"><h3>Teacher Schedule</h3></div>
        <div class="table-container">
            <table class="week">
                <thead>
                <tr>
                    <th>Time</th>
                    @foreach (\App\Models\Schedule::DAYS as $n => $name)
                        <th class="{{ $n === $todayNo ? 'today' : '' }}">{{ $name }}</th>
                    @endforeach
                </tr>
                </thead>
                <tbody>
                @foreach ($slots as $slotName => $slot)
                    <tr>
                        <td class="slot">{{ $slotName }}</td>
                        @foreach (\App\Models\Schedule::DAYS as $day => $_)
                            <td class="{{ $day === $todayNo ? 'today' : '' }}">
                                @foreach ($grid[$slotName][$day] as $s)
                                    <div class="event"><b>{{ $s->schoolClass->name }}</b>{{ \App\Support\Fmt::time($s->start_time) }} - {{ \App\Support\Fmt::time($s->end_time) }}<br>Room {{ $s->room->code ?? '-' }}</div>
                                @endforeach
                            </td>
                        @endforeach
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
