@extends('layouts.admin')
@section('title', 'Dashboard')
@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
@endsection

@section('body')
<main>
    <div class="header" id="page-content">
        <h2>Dashboard</h2>
        <div class="right-side"><div class="account">{{ auth()->user()->name }}</div></div>
    </div>

    @include('partials.flash')

    <div class="container">
        @include('admin.partials.stat-cards')
    </div>

    <div class="row1">
        <div class="left">
            <div class="teacher">
                <div class="header">
                    <h4>Teachers</h4>
                    <button class="teacher-btn"><i class="fa-solid fa-plus"></i> <a href="{{ route('admin.teachers.create') }}">Add Teacher</a></button>
                </div>
                <div class="tbl">
                    <div class="table-cart">
                        <table class="table">
                            <thead><tr><th>ID</th><th>Name</th><th>Department</th><th>Email</th><th>Action</th></tr></thead>
                            <tbody>
                            @forelse ($teachers as $t)
                                <tr>
                                    <td>{{ $t->teacher_code }}</td>
                                    <td>{{ $t->name }}</td>
                                    <td>{{ $t->department }}</td>
                                    <td>{{ $t->email }}</td>
                                    <td>
                                        <a class="action-btn edit-btn" href="{{ route('admin.teachers.edit', $t) }}"><i class="fa-solid fa-pen-to-square"></i></a>
                                        <form class="inline" method="POST" action="{{ route('admin.teachers.destroy', $t) }}" data-confirm="Delete this teacher?">
                                            @csrf @method('DELETE')
                                            <button class="action-btn delete-btn"><i class="fa-solid fa-trash-can"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="empty-row">No teachers yet.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="right">
            <div class="student">
                <div class="header">
                    <h4>Students</h4>
                    <button class="student-btn"><i class="fa-solid fa-plus"></i> <a href="{{ route('admin.students.create') }}">Add Student</a></button>
                </div>
                <div class="tbl">
                    <div class="table-cart">
                        <table class="table">
                            <thead><tr><th>ID</th><th>Name</th><th>Major</th><th>Action</th></tr></thead>
                            <tbody>
                            @forelse ($students as $s)
                                <tr>
                                    <td>{{ $s->student_code }}</td>
                                    <td>{{ $s->name }}</td>
                                    <td>{{ $s->major->name ?? '-' }}</td>
                                    <td>
                                        <a class="action-btn edit-btn" href="{{ route('admin.students.edit', $s) }}"><i class="fa-solid fa-pen-to-square"></i></a>
                                        <form class="inline" method="POST" action="{{ route('admin.students.destroy', $s) }}" data-confirm="Delete this student?">
                                            @csrf @method('DELETE')
                                            <button class="action-btn delete-btn"><i class="fa-solid fa-trash-can"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="empty-row">No students yet.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
