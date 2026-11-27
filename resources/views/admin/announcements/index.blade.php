@extends('layouts.admin')
@section('title', 'Announcements')
@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin/class.css') }}">
@endsection

@section('body')
<main>
    <div class="header">
        <h2>Announcements</h2>
        <div class="right-side"><div class="account">{{ auth()->user()->name }}</div></div>
    </div>

    @include('partials.flash')

    <div class="class-cart">
        <div class="class-container">
            <div class="content">
                <div class="header-cart">
                    <div class="name"><i class="fa-solid fa-bullhorn"></i> <span>Announcements shown to students</span></div>
                    <div class="function">
                        <button type="button" onclick="location.href='{{ route('admin.announcements.create') }}'"><i class="fa-solid fa-plus"></i> New announcement</button>
                    </div>
                </div>

                <div class="tbl-class">
                    <table>
                        <thead><tr><th>Posted</th><th>Category</th><th>Title</th><th>For</th><th>Event date</th><th>Action</th></tr></thead>
                        <tbody>
                        @forelse ($announcements as $a)
                            <tr>
                                <td>{{ $a->created_at->format('M j, Y') }}</td>
                                <td>{{ $a->category_info['label'] }}</td>
                                <td>{{ $a->title }}</td>
                                <td>{{ $a->schoolClass->name ?? 'Everyone' }}</td>
                                <td>{{ $a->event_date ? $a->event_date->format('D, M j') : '-' }}</td>
                                <td>
                                    <form class="inline" method="POST" action="{{ route('admin.announcements.destroy', $a) }}" data-confirm="Delete this announcement?">
                                        @csrf @method('DELETE')
                                        <button class="action-btn delete-btn"><i class="fa-solid fa-trash-can"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="empty-row">No announcements yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $announcements->links('vendor.pagination.school') }}
            </div>
        </div>
    </div>
</main>
@endsection
