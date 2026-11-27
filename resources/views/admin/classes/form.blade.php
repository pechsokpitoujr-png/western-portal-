@extends('layouts.form')
@section('title', $class->exists ? 'Edit class' : 'Add class')

@section('content')
<form method="POST" action="{{ $class->exists ? route('admin.classes.update', $class) : route('admin.classes.store') }}">
    @csrf
    @if ($class->exists) @method('PUT') @endif

    <div class="card">
        <h2>{{ $class->exists ? 'Edit class' : 'Add class' }}</h2>
        <div class="content">
            <label for="name">Class name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $class->name) }}" placeholder="e.g. PHP Class">
            @error('name') <span class="field-error">{{ $message }}</span> @enderror

            <div class="row2">
                <div>
                    <label for="code">Code</label>
                    <input type="text" id="code" name="code" value="{{ old('code', $class->code) }}" placeholder="e.g. PHP01">
                    @error('code') <span class="field-error">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label for="section">Section</label>
                    <input type="text" id="section" name="section" value="{{ old('section', $class->section) }}" placeholder="e.g. CS-Y3-A">
                </div>
            </div>

            <label for="major_id">Major</label>
            <select id="major_id" name="major_id">
                <option value="">Select Major</option>
                @foreach ($majors as $m)
                    <option value="{{ $m->id }}" @selected((string) old('major_id', $class->major_id) === (string) $m->id)>{{ $m->name }}</option>
                @endforeach
            </select>

            <label for="subject_id">Subject (used for grades)</label>
            <select id="subject_id" name="subject_id">
                <option value="">- none -</option>
                @foreach ($subjects as $s)
                    <option value="{{ $s->id }}" @selected((string) old('subject_id', $class->subject_id) === (string) $s->id)>{{ $s->code }} - {{ $s->name }}</option>
                @endforeach
            </select>

            <label for="teacher_id">Homeroom teacher</label>
            <select id="teacher_id" name="teacher_id">
                <option value="">- none -</option>
                @foreach ($teachers as $t)
                    <option value="{{ $t->id }}" @selected((string) old('teacher_id', $class->teacher_id) === (string) $t->id)>{{ $t->name }}</option>
                @endforeach
            </select>

            @php
                $selectedStudents = array_map('intval', (array) old('students', $class->exists ? $class->students->pluck('id')->all() : []));
            @endphp

            <input type="hidden" name="students_present" value="1">
            <div class="picker-heading">
                <label for="students">Students in this class</label>
                <span class="picker-count" id="selectedCount">0 selected</span>
            </div>

            <div class="picker-toolbar">
                <input type="search" id="studentSearch" class="picker-search" placeholder="Search code or name..." autocomplete="off" aria-label="Search students">
                <select id="studentMajorFilter" class="picker-filter" aria-label="Filter by major">
                    <option value="">All majors</option>
                    @foreach ($majors as $m)
                        <option value="{{ $m->id }}">{{ $m->name }}</option>
                    @endforeach
                </select>
                <select id="studentStatusFilter" class="picker-filter" aria-label="Filter by status">
                    <option value="">All statuses</option>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>

            <div class="student-picker" id="students">
                @forelse ($students as $s)
                    <label class="student-option"
                           data-search="{{ mb_strtolower($s->student_code . ' ' . $s->name) }}"
                           data-major="{{ $s->major_id }}"
                           data-status="{{ $s->status }}">
                        <input type="checkbox" name="students[]" value="{{ $s->id }}" @checked(in_array($s->id, $selectedStudents, true))>
                        <span class="student-info">
                            <span class="student-name"><strong>{{ $s->student_code }}</strong> {{ $s->name }}</span>
                            <span class="student-meta">{{ $s->major->name ?? 'No major' }} &middot; {{ $s->status }}</span>
                        </span>
                    </label>
                @empty
                    <p class="sub-text">No students yet. Add students first.</p>
                @endforelse
            </div>

            <div class="picker-actions">
                <button type="button" class="pick-shown">Select shown</button>
                <button type="button" class="auto-major">Auto-fill by major</button>
                <button type="button" class="clear-all">Clear</button>
            </div>
            @error('students') <span class="field-error">{{ $message }}</span> @enderror
            @error('students.*') <span class="field-error">{{ $message }}</span> @enderror

            <label for="room_id">Room</label>
            <select id="room_id" name="room_id">
                <option value="">- none -</option>
                @foreach ($rooms as $r)
                    <option value="{{ $r->id }}" @selected((string) old('room_id', $class->room_id) === (string) $r->id)>{{ $r->code }}</option>
                @endforeach
            </select>

            <div class="row2">
                <div>
                    <label for="color">Color</label>
                    <input type="color" id="color" name="color" value="{{ old('color', $class->color ?: '#4361ec') }}">
                </div>
                <div>
                    <label for="lessons_total">Total lessons</label>
                    <input type="number" id="lessons_total" name="lessons_total" min="1" value="{{ old('lessons_total', $class->lessons_total ?: 20) }}">
                </div>
            </div>
            @error('color') <span class="field-error">{{ $message }}</span> @enderror

            <label for="icon">Icon (Font Awesome class)</label>
            <input type="text" id="icon" name="icon" value="{{ old('icon', $class->icon ?: 'fa-solid fa-book') }}">

            <label for="status">Status</label>
            <select id="status" name="status">
                @foreach (['Active', 'Inactive'] as $st)
                    <option value="{{ $st }}" @selected(old('status', $class->status ?: 'Active') === $st)>{{ $st }}</option>
                @endforeach
            </select>

            <div class="btn">
                <a class="cancel-btn" href="{{ route('admin.classes.index') }}">Cancel</a>
                <button type="submit" class="Save-btn">Save</button>
            </div>
        </div>
    </div>
</form>

<script>
    (function () {
        const picker = document.getElementById('students');
        if (!picker) return;

        const rows = Array.from(picker.querySelectorAll('.student-option'));
        const boxes = Array.from(picker.querySelectorAll('input[type="checkbox"]'));
        const search = document.getElementById('studentSearch');
        const majorFilter = document.getElementById('studentMajorFilter');
        const statusFilter = document.getElementById('studentStatusFilter');
        const counter = document.getElementById('selectedCount');
        const classMajor = document.getElementById('major_id');

        function matches(row) {
            const query = (search?.value || '').trim().toLowerCase();
            const major = majorFilter?.value || '';
            const status = statusFilter?.value || '';
            const haystack = (row.dataset.search || '').toLowerCase();

            return (!query || haystack.includes(query))
                && (!major || row.dataset.major === major)
                && (!status || row.dataset.status === status);
        }

        function applyFilters() {
            rows.forEach(function (row) {
                row.hidden = !matches(row);
            });
        }

        function updateCount() {
            if (!counter) return;
            const total = boxes.filter(function (box) { return box.checked; }).length;
            counter.textContent = total + ' selected';
        }

        search?.addEventListener('input', applyFilters);
        majorFilter?.addEventListener('change', applyFilters);
        statusFilter?.addEventListener('change', applyFilters);
        picker.addEventListener('change', function (event) {
            if (event.target.matches('input[type="checkbox"]')) updateCount();
        });

        document.querySelector('.pick-shown')?.addEventListener('click', function () {
            rows.forEach(function (row) {
                if (row.hidden) return;
                const box = row.querySelector('input[type="checkbox"]');
                if (box) box.checked = true;
            });
            updateCount();
        });

        document.querySelector('.clear-all')?.addEventListener('click', function () {
            boxes.forEach(function (box) { box.checked = false; });
            updateCount();
        });

        document.querySelector('.auto-major')?.addEventListener('click', function () {
            const majorId = classMajor?.value || '';
            if (!majorId) {
                alert('Choose a class major first.');
                return;
            }

            rows.forEach(function (row) {
                if (row.dataset.major !== majorId || row.dataset.status !== 'Active') return;
                const box = row.querySelector('input[type="checkbox"]');
                if (box) box.checked = true;
            });
            updateCount();
        });

        applyFilters();
        updateCount();
    })();
</script>
@endsection
