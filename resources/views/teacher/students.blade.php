@extends('layouts.teacher')
@section('title', 'Student List')

@section('content')
    <div class="card">
        <div class="card-head">
            <h3>Student List</h3>
            <form method="GET" action="{{ route('teacher.students.index') }}" class="tools">
                <input class="search" type="text" name="q" value="{{ $q }}" placeholder="Search students...">
            </form>
        </div>
        <div class="table-container">
            <table>
                <thead><tr><th>ID</th><th>Name</th><th>Class</th><th>Email</th><th>Status</th></tr></thead>
                <tbody>
                @forelse ($rows as $r)
                    <tr>
                        <td>{{ $r['student']->student_code }}</td>
                        <td>{{ $r['student']->name }}</td>
                        <td>{{ $r['class']->name }}</td>
                        <td>{{ $r['student']->email }}</td>
                        <td><span class="badge {{ $r['student']->status === 'Active' ? 'green' : 'orange' }}">{{ $r['student']->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-row">No students found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
