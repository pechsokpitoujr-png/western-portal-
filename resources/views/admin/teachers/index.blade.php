@extends('layouts.admin')
@section('title', 'Teachers')
@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin/teacher.css') }}">
@endsection

@section('body')
@include('admin.partials.topbar')
<main>
    <div class="cart-header">
        <h4>Teachers</h4>
        <p>Manage all teachers information ({{ $total }} total)</p>
    </div>

    @include('partials.flash')

    <div class="container">
        <div class="teacher">
            <div class="content">
                <form method="GET" action="{{ route('admin.teachers.index') }}" class="header-cart">
                    <div class="left">
                        <div class="input">
                            <input type="text" name="q" value="{{ $q }}" placeholder="Search teachers">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                    </div>
                    <div class="right">
                        <div class="teacher-btn">
                            <button type="button" onclick="location.href='{{ route('admin.teachers.create') }}'"><i class="fa-solid fa-plus"></i> Add Teacher</button>
                        </div>
                    </div>
                </form>

                <div class="table-container" tabindex="0" role="region" aria-label="Teachers table">
                    <table>
                        <thead>
                        <tr><th>Teacher ID</th><th>Name</th><th>Department</th><th>Email</th><th>Phone</th><th>Room</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                        @forelse ($teachers as $t)
                            <tr>
                                <td class="cell-code">{{ $t->teacher_code }}</td>
                                <td><span class="cell-content" title="{{ $t->name }}">{{ $t->name }}</span></td>
                                <td>{{ $t->department ?: '-' }}</td>
                                <td><span class="cell-content" title="{{ $t->email }}">{{ $t->email }}</span></td>
                                <td class="cell-muted">{{ $t->phone ?: '-' }}</td>
                                <td>{{ $t->room ?: '-' }}</td>
                                <td>
                                    <div class="table-actions">
                                        <a class="action-btn edit-btn" href="{{ route('admin.teachers.edit', $t) }}" title="Edit teacher" aria-label="Edit teacher"><i class="fa-solid fa-pen-to-square"></i></a>
                                        <form class="inline" method="POST" action="{{ route('admin.teachers.destroy', $t) }}" data-confirm="You want to delete this teacher information?">
                                            @csrf @method('DELETE')
                                            <button class="action-btn delete-btn" type="submit" title="Delete teacher" aria-label="Delete teacher"><i class="fa-solid fa-trash-can"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="empty-row">No teachers found.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $teachers->links('vendor.pagination.school') }}
            </div>
        </div>
    </div>
</main>
@endsection
