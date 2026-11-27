@extends('layouts.form')
@section('title', 'Add schedule')

@section('content')
<form method="POST" action="{{ route('admin.schedule.store') }}">
    @csrf
    <div class="card">
        <h2>Add schedule</h2>
        <div class="content">
            <label for="school_class_id">Class</label>
            <select id="school_class_id" name="school_class_id">
                <option value="">Select class</option>
                @foreach ($classes as $c)
                    <option value="{{ $c->id }}" @selected((string) old('school_class_id') === (string) $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
            @error('school_class_id') <span class="field-error">{{ $message }}</span> @enderror

            <label for="day">Day</label>
            <select id="day" name="day">
                @foreach (\App\Models\Schedule::DAYS as $n => $name)
                    <option value="{{ $n }}" @selected((int) old('day', 1) === $n)>{{ $name }}</option>
                @endforeach
            </select>

            <div class="row2">
                <div>
                    <label for="start_time">Start</label>
                    <input type="time" id="start_time" name="start_time" value="{{ old('start_time', '08:00') }}">
                    @error('start_time') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label for="end_time">End</label>
                    <input type="time" id="end_time" name="end_time" value="{{ old('end_time', '09:30') }}">
                    @error('end_time') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <label for="room_id">Room</label>
            <select id="room_id" name="room_id">
                <option value="">- none -</option>
                @foreach ($rooms as $r)
                    <option value="{{ $r->id }}" @selected((string) old('room_id') === (string) $r->id)>{{ $r->code }}</option>
                @endforeach
            </select>

            <div class="btn">
                <a class="cancel-btn" href="{{ route('admin.schedule.index') }}">Cancel</a>
                <button type="submit" class="Save-btn">Save</button>
            </div>
        </div>
    </div>
</form>
@endsection
