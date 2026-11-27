@extends('layouts.admin')
@section('title', 'Classes')
@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin/class.css') }}">
@endsection

@section('body')
<main>
    <div class="header">
        <h2>Classes</h2>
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
                    <div class="name"><i class="fa-solid fa-school"></i> <span>Class List</span></div>
                    <form method="GET" action="{{ route('admin.classes.index') }}" class="function">
                        <div class="input">
                            <input type="text" name="q" value="{{ $q }}" placeholder="Search class">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                        <button type="button" onclick="location.href='{{ route('admin.classes.create') }}'"><i class="fa-solid fa-plus"></i> Add Class</button>
                    </form>
                </div>

                <div class="tbl-class">
                    <table>
                        <thead>
                        <tr><th>No</th><th>Class</th><th>Major</th><th>Room</th><th>Homeroom Teacher</th><th>Students</th><th>Status</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                        @forelse ($classes as $c)
                            <tr>
                                <td>{{ $classes->firstItem() + $loop->index }}</td>
                                <td>{{ $c->name }} <small>({{ $c->code }})</small></td>
                                <td>{{ $c->major->name ?? '-' }}</td>
                                <td>{{ $c->room->code ?? '-' }}</td>
                                <td>{{ $c->teacher->name ?? '-' }}</td>
                                <td>{{ $c->students_count }}</td>
                                <td>{{ $c->status }}</td>
                                <td>
                                    <a class="action-btn edit-btn" href="{{ route('admin.classes.edit', $c) }}"><i class="fa-solid fa-pen-to-square"></i></a>
                                    <form class="inline" method="POST" action="{{ route('admin.classes.destroy', $c) }}" data-confirm="Delete this class?">
                                        @csrf @method('DELETE')
                                        <button class="action-btn delete-btn"><i class="fa-solid fa-trash-can"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="empty-row">No classes found.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $classes->links('vendor.pagination.school') }}
            </div>
        </div>
    </div>
</main>
@endsection
