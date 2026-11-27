@extends('layouts.form')
@section('title', $teacher->exists ? 'Edit teacher' : 'Add teacher')

@section('content')
<form method="POST" action="{{ $teacher->exists ? route('admin.teachers.update', $teacher) : route('admin.teachers.store') }}">
    @csrf
    @if ($teacher->exists) @method('PUT') @endif

    <div class="card">
        <h2>{{ $teacher->exists ? 'Edit teacher' : 'Add teacher' }}</h2>
        <div class="content">
            <label for="teacher_code">Teacher ID</label>
            <input type="text" id="teacher_code" name="teacher_code" value="{{ old('teacher_code', $teacher->teacher_code) }}" placeholder="e.g. T016">
            @error('teacher_code') <span class="field-error">{{ $message }}</span> @enderror

            <label for="name">Teacher Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $teacher->user->name ?? '') }}" placeholder="Full name">
            @error('name') <span class="field-error">{{ $message }}</span> @enderror

            <label for="department">Department</label>
            <select id="department" name="department">
                <option value="">Select Department</option>
                @foreach ($departments as $d)
                    <option value="{{ $d }}" @selected(old('department', $teacher->department) === $d)>{{ $d }}</option>
                @endforeach
            </select>
            @error('department') <span class="field-error">{{ $message }}</span> @enderror

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $teacher->user->email ?? '') }}" placeholder="name@gmail.com">
            @error('email') <span class="field-error">{{ $message }}</span> @enderror

            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone', $teacher->phone) }}">
            @error('phone') <span class="field-error">{{ $message }}</span> @enderror

            <label for="room">Room</label>
            <input type="text" id="room" name="room" value="{{ old('room', $teacher->room) }}" placeholder="e.g. MF-06">
            @error('room') <span class="field-error">{{ $message }}</span> @enderror

            <label for="username">Login username</label>
            <input type="text" id="username" name="username" value="{{ old('username', $teacher->user->username ?? '') }}">
            @error('username') <span class="field-error">{{ $message }}</span> @enderror

            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="new-password">
            <span class="hint">{{ $teacher->exists ? 'Leave empty to keep the current password.' : 'At least 6 characters.' }}</span>
            @error('password') <span class="field-error">{{ $message }}</span> @enderror

            <div class="btn">
                <a class="cancel-btn" href="{{ route('admin.teachers.index') }}">Cancel</a>
                <button type="submit" class="Save-btn">Save</button>
            </div>
        </div>
    </div>
</form>
@endsection
