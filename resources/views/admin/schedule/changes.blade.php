@extends('layouts.admin')
@section('title', 'Schedule changes')
@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin/schedule.css') }}">
@endsection

@section('body')
<main>
    <div class="header">
        <h2>Schedule changes &amp; holidays</h2>
        <div class="right-side"><div class="account">{{ auth()->user()->name }}</div></div>
    </div>

    @include('partials.flash')

    <p style="margin:0 0 16px"><a href="{{ route('admin.schedule.index') }}"><i class="fa-solid fa-arrow-left"></i> Back to timetable</a></p>

    <div class="panel-form">
        <h3>Cancel a class or add a makeup class</h3>
        <form method="POST" action="{{ route('admin.changes.store') }}">
            @csrf
            <div class="grid">
                <div><label>Type</label>
                    <select name="type"><option value="cancel">Cancel class</option><option value="makeup">Makeup class</option></select></div>
                <div><label>Class</label>
                    <select name="school_class_id">@foreach ($classes as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach</select></div>
                <div><label>Date</label><input type="date" name="date" value="{{ old('date', today()->toDateString()) }}"></div>
                <div><label>Start (makeup)</label><input type="time" name="start_time"></div>
                <div><label>End (makeup)</label><input type="time" name="end_time"></div>
                <div><label>Room (makeup)</label>
                    <select name="room_id"><option value="">-</option>@foreach ($rooms as $r)<option value="{{ $r->id }}">{{ $r->code }}</option>@endforeach</select></div>
                <div><label>Reason / note</label><input type="text" name="note" maxlength="255"></div>
            </div>
            @foreach ($errors->all() as $e) <span class="field-error">{{ $e }}</span> @endforeach
            <button class="submit" type="submit">Save change</button>
        </form>
    </div>

    <div class="class-cart"><div class="class-container"><div class="content">
        <div class="tbl-class">
            <table>
                <thead><tr><th>Date</th><th>Type</th><th>Class</th><th>Time</th><th>Room</th><th>Note</th><th>Action</th></tr></thead>
                <tbody>
                @forelse ($changes as $ch)
                    <tr>
                        <td>{{ $ch->date->format('D, M j Y') }}</td>
                        <td>{{ ucfirst($ch->type) }}</td>
                        <td>{{ $ch->schoolClass->name ?? '' }}</td>
                        <td>{{ $ch->start_time ? \App\Support\Fmt::time($ch->start_time) . ' - ' . \App\Support\Fmt::time($ch->end_time) : '-' }}</td>
                        <td>{{ $ch->room->code ?? '-' }}</td>
                        <td>{{ $ch->note }}</td>
                        <td>
                            <form class="inline" method="POST" action="{{ route('admin.changes.destroy', $ch) }}" data-confirm="Remove this change?">
                                @csrf @method('DELETE')
                                <button class="action-btn delete-btn"><i class="fa-solid fa-trash-can"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty-row">No schedule changes.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div></div></div>

    <div class="panel-form" style="margin-top:22px">
        <h3>School holidays</h3>
        <form method="POST" action="{{ route('admin.holidays.store') }}">
            @csrf
            <div class="grid">
                <div><label>Date</label><input type="date" name="date"></div>
                <div><label>Name</label><input type="text" name="name" placeholder="e.g. Khmer New Year"></div>
            </div>
            <button class="submit" type="submit">Add holiday</button>
        </form>
    </div>

    <div class="class-cart"><div class="class-container"><div class="content">
        <div class="tbl-class">
            <table>
                <thead><tr><th>Date</th><th>Holiday</th><th>Action</th></tr></thead>
                <tbody>
                @forelse ($holidays as $h)
                    <tr>
                        <td>{{ $h->date->format('D, M j Y') }}</td>
                        <td>{{ $h->name }}</td>
                        <td>
                            <form class="inline" method="POST" action="{{ route('admin.holidays.destroy', $h) }}" data-confirm="Remove this holiday?">
                                @csrf @method('DELETE')
                                <button class="action-btn delete-btn"><i class="fa-solid fa-trash-can"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="empty-row">No holidays.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div></div></div>
</main>
@endsection
