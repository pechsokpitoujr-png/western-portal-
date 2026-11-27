@extends('layouts.teacher')
@section('title', 'Class')

@section('content')
    <div class="card">
        <div class="card-head"><h3>Class</h3></div>
        <div class="table-container">
            <table>
                <thead><tr><th>Class</th><th>Course</th><th>Major</th><th>Room</th><th>Students</th></tr></thead>
                <tbody>
                @forelse ($classes as $c)
                    <tr>
                        <td>{{ $c->name }}</td>
                        <td>{{ $c->subject->name ?? '-' }}</td>
                        <td>{{ $c->major->name ?? '-' }}</td>
                        <td>{{ $c->room->code ?? '-' }}</td>
                        <td>{{ $c->students_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-row">No classes assigned yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
