<aside>
    <div class="logo">
        <a href="{{ route('admin.dashboard') }}" aria-label="Western University home">
            <img src="{{ asset('images/logo_wu_1.png') }}" alt="Western University logo">
        </a>
    </div>

    <div class="list">
        <p>Menu</p>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fa-solid fa-house"></i> Dashboard</a>
        <a href="{{ route('admin.teachers.index') }}" class="{{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}"><i class="fa-solid fa-chalkboard-user"></i> Teachers</a>
        <a href="{{ route('admin.students.index') }}" class="{{ request()->routeIs('admin.students.*') ? 'active' : '' }}"><i class="fa-solid fa-user-graduate"></i> Students</a>
        <a href="{{ route('admin.classes.index') }}" class="{{ request()->routeIs('admin.classes.*') ? 'active' : '' }}"><i class="fa-solid fa-school"></i> Classes</a>
        <a href="{{ route('admin.subjects.index') }}" class="{{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}"><i class="fa-solid fa-book"></i> Subjects</a>
        <a href="{{ route('admin.schedule.index') }}" class="{{ request()->routeIs('admin.schedule.*', 'admin.changes.*') ? 'active' : '' }}"><i class="fa-regular fa-rectangle-list"></i> Schedule</a>
        <a href="{{ route('admin.rooms.index') }}" class="{{ request()->routeIs('admin.rooms.*') ? 'active' : '' }}"><i class="fa-solid fa-door-open"></i> Room Control</a>
        <a href="{{ route('admin.announcements.index') }}" class="{{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}"><i class="fa-solid fa-bullhorn"></i> Announcements</a>
        <p>Report</p>
        <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"><i class="fa-solid fa-chart-simple"></i> Reports</a>
    </div>

    <form method="POST" action="{{ route('logout') }}" class="logout-form" data-confirm="Are you sure you want to logout?">
        @csrf
        <div class="logout" id="logoutButton">
            <button type="submit"><span>Logout</span> <i class="fa-solid fa-arrow-right-from-bracket"></i></button>
        </div>
    </form>
</aside>
