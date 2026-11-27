<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Teacher</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css">
    <link rel="stylesheet" href="{{ asset('css/teacher/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body class="portal-teacher">
<aside>
    <div class="logo">
        <a href="{{ route('teacher.dashboard') }}"><img src="{{ asset('images/logo_wu_1.png') }}" alt="Western University logo"></a>
    </div>

    <div class="list">
        <a href="{{ route('teacher.dashboard') }}" class="menu-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a href="{{ route('teacher.classes.index') }}" class="menu-link {{ request()->routeIs('teacher.classes.*') ? 'active' : '' }}"><i class="fa-solid fa-school"></i> Class</a>
        <a href="{{ route('teacher.students.index') }}" class="menu-link {{ request()->routeIs('teacher.students.*') ? 'active' : '' }}"><i class="fa-solid fa-user-graduate"></i> Student List</a>
        <a href="{{ route('teacher.attendance.index') }}" class="menu-link {{ request()->routeIs('teacher.attendance.index') ? 'active' : '' }}"><i class="fa-solid fa-clipboard-check"></i> Attendance</a>
        <a href="{{ route('teacher.attendance.tracker') }}" class="menu-link {{ request()->routeIs('teacher.attendance.tracker', 'teacher.attendance.student') ? 'active' : '' }}"><i class="fa-solid fa-chart-line"></i> Attendance Tracker</a>
        <a href="{{ route('teacher.myclasses.index') }}" class="menu-link {{ request()->routeIs('teacher.myclasses.*') ? 'active' : '' }}"><i class="fa-solid fa-people-roof"></i> My Classes</a>
        <a href="{{ route('teacher.grades.index') }}" class="menu-link {{ request()->routeIs('teacher.grades.*') ? 'active' : '' }}"><i class="fa-solid fa-chart-simple"></i> Student Grades</a>
        <a href="{{ route('teacher.reports.index') }}" class="menu-link {{ request()->routeIs('teacher.reports.*') ? 'active' : '' }}"><i class="fa-solid fa-file-lines"></i> Study Report</a>
        <a href="{{ route('teacher.schedule.index') }}" class="menu-link {{ request()->routeIs('teacher.schedule.*') ? 'active' : '' }}"><i class="fa-solid fa-regular fa-rectangle-list"></i> Class Schedule</a>
    </div>

    <form method="POST" action="{{ route('logout') }}" class="logout-form"
          data-confirm="Are you sure you want to log out of the Teacher Portal? You will need to sign in again to continue."
          data-confirm-title="Log out of Teacher Portal?"
          data-confirm-text="Yes, log out">
        @csrf
        <div class="logout">
            <button type="submit"><span>Logout</span> <i class="fa-solid fa-arrow-right-from-bracket"></i></button>
        </div>
    </form>
</aside>

<main>
    <div class="header">
        <h2>@yield('title')</h2>
        <div class="account"><i class="fa-solid fa-circle-user"></i>{{ auth()->user()->name }}</div>
    </div>

    <div class="container">
        @include('partials.flash')
        @yield('content')
    </div>
</main>

<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
