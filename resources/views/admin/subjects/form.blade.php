@extends('layouts.form')
@section('title', $subject->exists ? 'Edit subject' : 'Add subject')

@section('content')
<form method="POST" action="{{ $subject->exists ? route('admin.subjects.update', $subject) : route('admin.subjects.store') }}">
    @csrf
    @if ($subject->exists) @method('PUT') @endif

    <div class="card">
        <h2>{{ $subject->exists ? 'Edit subject' : 'Add subject' }}</h2>
        <div class="content">
            <label for="code">Subject code</label>
            <input type="text" id="code" name="code" value="{{ old('code', $subject->code) }}" placeholder="e.g. PHP01">
            @error('code') <span class="field-error">{{ $message }}</span> @enderror

            <label for="name">Subject name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $subject->name) }}">
            @error('name') <span class="field-error">{{ $message }}</span> @enderror

            <label for="major_id">Major</label>
            <select id="major_id" name="major_id">
                <option value="">Select Major</option>
                @foreach ($majors as $m)
                    <option value="{{ $m->id }}" @selected((string) old('major_id', $subject->major_id) === (string) $m->id)>{{ $m->name }}</option>
                @endforeach
            </select>

            <label for="credit_hours">Credit hours</label>
            <input type="number" id="credit_hours" name="credit_hours" min="1" value="{{ old('credit_hours', $subject->credit_hours ?: 45) }}">
            @error('credit_hours') <span class="field-error">{{ $message }}</span> @enderror

            <label for="teacher_id">Teacher</label>
            <select id="teacher_id" name="teacher_id">
                <option value="">- none -</option>
                @foreach ($teachers as $t)
                    <option value="{{ $t->id }}" @selected((string) old('teacher_id', $subject->teacher_id) === (string) $t->id)>{{ $t->name }}</option>
                @endforeach
            </select>

            <label for="status">Status</label>
            <select id="status" name="status">
                @foreach (['Active', 'Inactive'] as $st)
                    <option value="{{ $st }}" @selected(old('status', $subject->status ?: 'Active') === $st)>{{ $st }}</option>
                @endforeach
            </select>

            <div class="btn">
                <a class="cancel-btn" href="{{ route('admin.subjects.index') }}">Cancel</a>
                <button type="submit" class="Save-btn">Save</button>
            </div>
        </div>
    </div>
</form>
@endsection
