<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Student Portal')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css">
    <link rel="stylesheet" href="{{ asset('css/student/style.css') }}">
    @stack('styles')
</head>
<body class="portal-student">
@php $unread = auth()->user()->unreadAnnouncementCount(); @endphp

<aside id="sidebar">
    <div class="logo">
        <a href="{{ route('student.classes.index') }}" aria-label="Western University home">
            <img src="{{ asset('images/logo_wu_1.png') }}" alt="Western University logo">
        </a>
    </div>

    <nav class="list">
        <p>Student</p>
        <a href="{{ route('student.classes.index') }}" class="{{ request()->routeIs('student.classes.*') ? 'active' : '' }}"><i class="fa-solid fa-school"></i>Class</a>
        <a href="{{ route('student.todos.index') }}" class="{{ request()->routeIs('student.todos.*') ? 'active' : '' }}"><i class="fa-solid fa-list-check"></i>To-Do List</a>
        <a href="{{ route('student.grades.index') }}" class="{{ request()->routeIs('student.grades.*') ? 'active' : '' }}"><i class="fa-solid fa-graduation-cap"></i>Academic &amp; Grade</a>
        <a href="{{ route('student.schedule.index') }}" class="{{ request()->routeIs('student.schedule.*') ? 'active' : '' }}"><i class="fa-regular fa-calendar-days"></i>Class Schedule</a>
        <a href="{{ route('student.announcements.index') }}" class="{{ request()->routeIs('student.announcements.*') ? 'active' : '' }}">
            <i class="fa-solid fa-bullhorn"></i>Announcement Center
            @if ($unread > 0)<span class="nav-badge">{{ $unread }}</span>@endif
        </a>
    </nav>

    <form method="POST" action="{{ route('logout') }}" class="logout-form" data-confirm="You want to logout!">
        @csrf
        <div class="logout" id="logoutButton">
            <button type="submit"><span>Logout</span><i class="fa-solid fa-arrow-right-from-bracket"></i></button>
        </div>
    </form>
</aside>

<main>
    <div class="header">
        <h2>@yield('heading', 'Student Portal')</h2>
        <div class="right-side"><div class="account">{{ auth()->user()->name }}</div></div>
    </div>

    <div class="page">
        @include('partials.flash')
        @yield('content')
    </div>
</main>

<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
