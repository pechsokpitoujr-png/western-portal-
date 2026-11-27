@extends('layouts.admin')
@section('title', 'Students')
@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin/student.css') }}">
@endsection

@section('body')
@include('admin.partials.topbar')
<main>
    <div class="cart-header">
        <h4>Students</h4>
        <p>Manage all students information ({{ $total }} total, {{ $active }} active)</p>
    </div>

    @include('partials.flash')

    <div class="container">
        <div class="teacher">
            <div class="content">
                <form method="GET" action="{{ route('admin.students.index') }}" class="header-cart">
                    <div class="left">
                        <div class="input">
                            <input type="text" name="q" value="{{ $q }}" placeholder="Search students">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                    </div>
                    <div class="right">
                        <div class="teacher-btn">
                            <button type="button" onclick="location.href='{{ route('admin.students.create') }}'"><i class="fa-solid fa-plus"></i> Add Student</button>
                        </div>
                    </div>
                </form>

                <div class="table-container" tabindex="0" role="region" aria-label="Students table">
                    <table>
                        <thead>
                        <tr><th>Student ID</th><th>Name</th><th>Class</th><th>Email</th><th>Phone</th><th>Major</th><th>Status</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                        @forelse ($students as $s)
                            @php
                                $classCodes = $s->classes->pluck('code')->implode(', ') ?: '-';
                                $isActive = strtolower((string) $s->status) === 'active';
                            @endphp
                            <tr>
                                <td class="cell-code">{{ $s->student_code }}</td>
                                <td><span class="cell-content" title="{{ $s->name }}">{{ $s->name }}</span></td>
                                <td><span class="cell-content" title="{{ $classCodes }}">{{ $classCodes }}</span></td>
                                <td><span class="cell-content" title="{{ $s->email }}">{{ $s->email }}</span></td>
                                <td class="cell-muted">{{ $s->phone ?: '-' }}</td>
                                <td><span class="cell-content" title="{{ $s->major->name ?? '-' }}">{{ $s->major->name ?? '-' }}</span></td>
                                <td><span class="status-badge {{ $isActive ? 'is-active' : 'is-inactive' }}">{{ $s->status ?: '-' }}</span></td>
                                <td>
                                    <div class="table-actions">
                                        <a class="action-btn edit-btn" href="{{ route('admin.students.edit', $s) }}" title="Edit student" aria-label="Edit student"><i class="fa-solid fa-pen-to-square"></i></a>
                                        <form class="inline" method="POST" action="{{ route('admin.students.destroy', $s) }}" data-confirm="You want to delete this student information?">
                                            @csrf @method('DELETE')
                                            <button class="action-btn delete-btn" type="submit" title="Delete student" aria-label="Delete student"><i class="fa-solid fa-trash-can"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="empty-row">No students found.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $students->links('vendor.pagination.school') }}
            </div>
        </div>
    </div>
</main>
@endsection
