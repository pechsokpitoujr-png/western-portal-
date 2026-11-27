@extends('layouts.form')
@section('title', $student->exists ? 'Edit student' : 'Add student')

@section('content')
<form method="POST" action="{{ $student->exists ? route('admin.students.update', $student) : route('admin.students.store') }}">
    @csrf
    @if ($student->exists) @method('PUT') @endif

    <div class="card">
        <h2>{{ $student->exists ? 'Edit student' : 'Add student' }}</h2>
        <div class="content">
            <label for="student_code">Student ID</label>
            <input type="text" id="student_code" name="student_code" value="{{ old('student_code', $student->student_code) }}" placeholder="e.g. S1031">
            @error('student_code') <span class="field-error">{{ $message }}</span> @enderror

            <label for="name">Student Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $student->user->name ?? '') }}" placeholder="Full name">
            @error('name') <span class="field-error">{{ $message }}</span> @enderror

            <label for="major_id">Major</label>
            <select id="major_id" name="major_id">
                <option value="">Select Major</option>
                @foreach ($majors as $m)
                    <option value="{{ $m->id }}" @selected((string) old('major_id', $student->major_id) === (string) $m->id)>{{ $m->name }}</option>
                @endforeach
            </select>
            @error('major_id') <span class="field-error">{{ $message }}</span> @enderror

            <label>Classes</label>
            <div class="check-list">
                @foreach ($allClasses as $c)
                    <label><input type="checkbox" name="classes[]" value="{{ $c->id }}" @checked(in_array($c->id, $selectedClasses))> {{ $c->name }}</label>
                @endforeach
            </div>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $student->user->email ?? '') }}">
            @error('email') <span class="field-error">{{ $message }}</span> @enderror

            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone', $student->phone) }}">
            @error('phone') <span class="field-error">{{ $message }}</span> @enderror

            <label for="status">Status</label>
            <select id="status" name="status">
                @foreach (['Active', 'Inactive'] as $st)
                    <option value="{{ $st }}" @selected(old('status', $student->status ?: 'Active') === $st)>{{ $st }}</option>
                @endforeach
            </select>

            <label for="username">Login username</label>
            <input type="text" id="username" name="username" value="{{ old('username', $student->user->username ?? '') }}">
            @error('username') <span class="field-error">{{ $message }}</span> @enderror

            <label for="password">Password</label>
            <input type="password" id="password" name="password" autocomplete="new-password">
            <span class="hint">{{ $student->exists ? 'Leave empty to keep the current password.' : 'At least 6 characters.' }}</span>
            @error('password') <span class="field-error">{{ $message }}</span> @enderror

            <div class="btn">
                <a class="cancel-btn" href="{{ route('admin.students.index') }}">Cancel</a>
                <button type="submit" class="Save-btn">Save</button>
            </div>
        </div>
    </div>
</form>
@endsection
