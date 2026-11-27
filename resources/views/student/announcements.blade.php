@extends('layouts.student')
@section('title', 'Announcement Center')
@section('heading', 'Announcement Center')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/student/announcement.css') }}">
@endpush

@section('content')
    <div class="infor-cart">
        @foreach (['exam' => 's', 'cancel' => 's', 'makeup' => '', 'holiday' => ''] as $key => $plural)
            @php $cat = $categories[$key]; @endphp
            <div class="total-cart">
                <div class="icon {{ $cat['cls'] }}"><i class="{{ $cat['icon'] }}"></i></div>
                <div class="info"><h4>{{ $cat['label'] }}{{ $plural }}</h4><p>{{ $counts[$key] ?? 0 }}</p></div>
            </div>
        @endforeach
    </div>

    <div class="ann-toolbar">
        <div class="tabs">
            <a class="tab {{ $filter === 'all' ? 'active' : '' }}" href="{{ route('student.announcements.index', ['q' => $q]) }}" style="text-decoration:none">All <span class="count">{{ $total }}</span></a>
            @foreach ($categories as $key => $cat)
                <a class="tab {{ $filter === $key ? 'active' : '' }}" href="{{ route('student.announcements.index', ['cat' => $key, 'q' => $q]) }}" style="text-decoration:none">
                    {{ $cat['label'] }} <span class="count">{{ $counts[$key] ?? 0 }}</span>
                </a>
            @endforeach
        </div>

        <div class="ann-tools">
            <form method="GET" action="{{ route('student.announcements.index') }}" style="display:contents">
                @if ($filter !== 'all')<input type="hidden" name="cat" value="{{ $filter }}">@endif
                <input type="search" name="q" value="{{ $q }}" class="field" placeholder="Search announcements... (Enter)">
            </form>
            <form method="POST" action="{{ route('student.announcements.readAll') }}" style="display:contents">
                @csrf
                <button type="submit" class="button button-soft"><i class="fa-solid fa-check-double"></i>Mark all as read</button>
            </form>
        </div>
    </div>

    <div id="annList">
        @forelse ($list as $a)
            @php
                $cat = $a->category_info;
                $unread = !in_array($a->id, $readIds);
                $inner = true;
            @endphp

            @if ($unread)
                <form method="POST" action="{{ route('student.announcements.read', $a) }}" style="display:block">
                    @csrf
                    <button type="submit" class="ann-card unread" style="width:100%">
            @else
                <div class="ann-card">
            @endif

                <div class="ann-icon {{ $cat['cls'] }}"><i class="{{ $cat['icon'] }}"></i></div>
                <div class="ann-main">
                    <div class="ann-title">
                        <strong>{{ $a->title }}</strong>
                        <span class="badge {{ $cat['badge'] }}">{{ $cat['label'] }}</span>
                        @if ($a->schoolClass)<span class="badge badge-gray">{{ $a->schoolClass->name }}</span>@endif
                        @if ($unread)<span class="unread-dot" title="Unread"></span>@endif
                    </div>
                    <p>{{ $a->body }}</p>
                    <div class="ann-meta">
                        @if ($a->event_date)
                            <span class="event"><i class="fa-regular fa-calendar"></i>{{ \App\Support\Fmt::date($a->event_date) }}{{ $a->event_time ? ', ' . \App\Support\Fmt::time($a->event_time) : '' }} ({{ strtolower(\App\Support\Fmt::rel($a->event_date)) }})</span>
                        @endif
                        @if ($a->room)<span><i class="fa-solid fa-door-open"></i>{{ $a->room }}</span>@endif
                        <span><i class="fa-regular fa-user"></i>{{ $a->author_name }}</span>
                        <span><i class="fa-regular fa-clock"></i>Posted {{ strtolower(\App\Support\Fmt::rel($a->created_at)) }}</span>
                    </div>
                </div>

            @if ($unread)
                    </button>
                </form>
            @else
                </div>
            @endif
        @empty
            <div class="panel"><div class="empty"><i class="fa-regular fa-bell-slash"></i>No announcements found.</div></div>
        @endforelse
    </div>
@endsection
