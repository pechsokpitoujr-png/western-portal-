@extends('layouts.admin')
@section('title', 'Subjects')
@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin/subject.css') }}">
@endsection

@section('body')
<main>
    <div class="header">
        <h2>Subjects</h2>
        <div class="right-side"><div class="account">{{ auth()->user()->name }}</div></div>
    </div>

    @include('partials.flash')

    <div class="container">
        @include('admin.partials.stat-cards')
    </div>

    <div class="class-cart">
        <div class="class-container">
            <div class="content">
                <div class="header-cart">
                    <div class="name"><i class="fa-solid fa-book"></i> <span>Subject List</span></div>
                    <form method="GET" action="{{ route('admin.subjects.index') }}" class="function">
                        <div class="input">
                            <input type="text" name="q" value="{{ $q }}" placeholder="Search subject">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                        <button type="button" onclick="location.href='{{ route('admin.subjects.create') }}'"><i class="fa-solid fa-plus"></i> Add Subject</button>
                    </form>
                </div>

                <div class="tbl-class">
                    <table>
                        <thead>
                        <tr><th>No</th><th>Code</th><th>Subject</th><th>Major</th><th>Credit hours</th><th>Teacher</th><th>Status</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                        @forelse ($subjects as $s)
                            <tr>
                                <td>{{ $subjects->firstItem() + $loop->index }}</td>
                                <td>{{ $s->code }}</td>
                                <td>{{ $s->name }}</td>
                                <td>{{ $s->major->name ?? '-' }}</td>
                                <td>{{ $s->credit_hours }}</td>
                                <td>{{ $s->teacher->name ?? '-' }}</td>
                                <td>{{ $s->status }}</td>
                                <td>
                                    <a class="action-btn edit-btn" href="{{ route('admin.subjects.edit', $s) }}"><i class="fa-solid fa-pen-to-square"></i></a>
                                    <form class="inline" method="POST" action="{{ route('admin.subjects.destroy', $s) }}" data-confirm="Delete this subject?">
                                        @csrf @method('DELETE')
                                        <button class="action-btn delete-btn"><i class="fa-solid fa-trash-can"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="empty-row">No subjects found.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $subjects->links('vendor.pagination.school') }}
            </div>
        </div>
    </div>
</main>
@endsection
