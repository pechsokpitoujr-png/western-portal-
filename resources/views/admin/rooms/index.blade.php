@extends('layouts.admin')
@section('title', 'Room Control')
@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin/room-control.css') }}">
@endsection

@section('body')
<main>
    <header>
        <div>
            <p class="eyebrow">FACILITIES</p>
            <h1>Room Control</h1>
            <p class="muted">Open rooms, manage AC and complete daily checks.</p>
        </div>
        <div class="operator"><i class="fa-solid fa-user-gear"></i> {{ auth()->user()->name }}</div>
    </header>

    @include('partials.flash')

    @if (!$selected)
        <div class="panel"><p>No rooms yet. Add the first room below.</p></div>
    @else
        <section class="summary">
            <article><span>Rooms open</span><strong>{{ $openCount }}</strong><small>Out of {{ $rooms->count() }} rooms</small></article>
            <article><span>AC running</span><strong>{{ $acCount }}</strong><small>Switch status overview</small></article>
            <article><span>Checks completed</span>
                <strong>{{ $inspection ? collect($inspection->checks)->filter()->count() : 0 }}/{{ count($checks) }}</strong>
                <small>For {{ $selected->code }} today</small></article>
        </section>

        <section class="layout">
            <div class="panel rooms-panel">
                <div class="panel-heading">
                    <div><h2>Classrooms</h2><p>Select a room to manage it.</p></div>
                    <form method="GET" action="{{ route('admin.rooms.index') }}">
                        <select name="room" onchange="this.form.submit()" aria-label="Select classroom">
                            @foreach ($rooms as $r)
                                <option value="{{ $r->id }}" @selected($r->id == $selected->id)>Room {{ $r->code }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <div class="room-list">
                    @foreach ($rooms as $r)
                        <a class="room {{ $r->id == $selected->id ? 'selected' : '' }}" href="{{ route('admin.rooms.index', ['room' => $r->id]) }}" style="text-decoration:none">
                            <span class="room-icon"><i class="fa-solid {{ $r->is_open ? 'fa-door-open' : 'fa-door-closed' }}"></i></span>
                            <span><b>{{ $r->code }}</b><small>{{ $r->floor }} &middot; {{ $r->seats }} seats</small></span>
                            <em class="status {{ $r->is_open ? 'open' : 'closed' }}">{{ $r->is_open ? 'Open' : 'Closed' }}</em>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="panel control-panel">
                <div class="panel-heading">
                    <div><h2>Room {{ $selected->code }}</h2><p>{{ $selected->floor }} &middot; {{ $selected->seats }} seats</p></div>
                    <span class="status {{ $selected->is_open ? 'open' : 'closed' }}">{{ $selected->is_open ? 'Open' : 'Closed' }}</span>
                </div>

                <div class="control-row">
                    <div class="control-icon"><i class="fa-solid fa-door-open"></i></div>
                    <div class="control-copy"><b>Room access</b><small>Mark the room as open or closed.</small></div>
                    <form method="POST" action="{{ route('admin.rooms.toggle', [$selected, 'door']) }}">
                        @csrf @method('PATCH')
                        <button class="toggle {{ $selected->is_open ? 'on' : '' }}">{{ $selected->is_open ? 'Close room' : 'Open room' }}</button>
                    </form>
                </div>

                <div class="control-row">
                    <div class="control-icon"><i class="fa-solid fa-snowflake"></i></div>
                    <div class="control-copy"><b>Air conditioning</b><small>{{ $selected->ac_on ? 'AC is currently running.' : 'AC is currently off.' }}</small></div>
                    <form method="POST" action="{{ route('admin.rooms.toggle', [$selected, 'ac']) }}">
                        @csrf @method('PATCH')
                        <button class="toggle {{ $selected->ac_on ? 'on' : '' }}">{{ $selected->ac_on ? 'Turn off' : 'Turn on' }}</button>
                    </form>
                </div>

                <div class="tip"><i class="fa-solid fa-circle-info"></i>
                    <span>These are software status controls. Real AC or door control requires compatible hardware and an integration/API.</span></div>
            </div>
        </section>

        <section class="panel inspection">
            <form method="POST" action="{{ route('admin.rooms.inspect', $selected) }}">
                @csrf
                <div class="panel-heading">
                    <div><h2>Daily room inspection</h2><p>Tick each item after physically checking it.</p></div>
                    @php $done = $inspection && collect($inspection->checks)->filter()->count() === count($checks); @endphp
                    <span class="status {{ $done ? 'open' : 'pending' }}">{{ $done ? 'Completed' : 'Not completed' }}</span>
                </div>

                <div class="check-grid">
                    @foreach ($checks as $key => [$label, $hint])
                        <label>
                            <input type="checkbox" name="checks[{{ $key }}]" value="1" @checked($inspection && ($inspection->checks[$key] ?? false))>
                            <span><b>{{ $label }}</b><small>{{ $hint }}</small></span>
                        </label>
                    @endforeach
                </div>

                <label class="issue-label" for="issueNote">Problem or maintenance note (optional)</label>
                <textarea id="issueNote" name="note" rows="3" placeholder="Example: AC is making unusual noise...">{{ old('note', $inspection->note ?? '') }}</textarea>

                <div class="inspection-footer">
                    <small>{{ $inspection ? 'Last saved ' . $inspection->created_at->diffForHumans() . '.' : 'Inspection is not saved yet.' }}</small>
                    <button type="submit" class="primary"><i class="fa-solid fa-check"></i> Save inspection</button>
                </div>
            </form>
        </section>
    @endif

    <section class="panel" style="margin-top:16px">
        <div class="panel-heading"><div><h2>Add a room</h2></div></div>
        <form method="POST" action="{{ route('admin.rooms.store') }}" class="inline-form">
            @csrf
            <input type="text" name="code" placeholder="Code e.g. A103" required>
            <input type="text" name="floor" placeholder="Floor e.g. Ground floor">
            <input type="number" name="seats" value="30" min="1" style="width:90px">
            <button type="submit" class="primary">Add room</button>
        </form>
        @error('code') <span class="field-error">{{ $message }}</span> @enderror
    </section>
</main>
@endsection
