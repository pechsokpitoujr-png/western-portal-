@extends('layouts.form')
@section('title', 'New announcement')

@section('content')
<form method="POST" action="{{ route('admin.announcements.store') }}">
    @csrf
    <div class="card">
        <h2>New announcement</h2>
        <div class="content">
            <label for="category">Category</label>
            <select id="category" name="category">
                @foreach ($categories as $key => $cat)
                    <option value="{{ $key }}" @selected(old('category') === $key)>{{ $cat['label'] }}</option>
                @endforeach
            </select>

            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}">
            @error('title') <span class="field-error">{{ $message }}</span> @enderror

            <label for="body">Message</label>
            <textarea id="body" name="body">{{ old('body') }}</textarea>
            @error('body') <span class="field-error">{{ $message }}</span> @enderror

            <label for="school_class_id">Send to</label>
            <select id="school_class_id" name="school_class_id">
                <option value="">Everyone (school-wide)</option>
                @foreach ($classes as $c)
                    <option value="{{ $c->id }}" @selected((string) old('school_class_id') === (string) $c->id)>{{ $c->name }} only</option>
                @endforeach
            </select>

            <div class="row2">
                <div><label for="event_date">Event date (optional)</label><input type="date" id="event_date" name="event_date" value="{{ old('event_date') }}"></div>
                <div><label for="event_time">Time (optional)</label><input type="time" id="event_time" name="event_time" value="{{ old('event_time') }}"></div>
            </div>

            <label for="room">Room (optional)</label>
            <input type="text" id="room" name="room" value="{{ old('room') }}">

            <div class="btn">
                <a class="cancel-btn" href="{{ route('admin.announcements.index') }}">Cancel</a>
                <button type="submit" class="Save-btn">Post</button>
            </div>
        </div>
    </div>
</form>
@endsection
