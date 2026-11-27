<div class="infor-cart">
    <div class="total-cart teachers">
        <div class="icon"><i class="fa-solid fa-users"></i></div>
        <div class="info"><h4>Total Teachers</h4><p>{{ $counts['teachers'] }}</p>
            <span><a href="{{ route('admin.teachers.index') }}">View all</a></span></div>
    </div>
    <div class="total-cart students">
        <div class="icon"><i class="fa-solid fa-users"></i></div>
        <div class="info"><h4>Total Students</h4><p>{{ $counts['students'] }}</p>
            <span><a href="{{ route('admin.students.index') }}">View all</a></span></div>
    </div>
    <div class="total-cart class">
        <div class="icon"><i class="fa-solid fa-book"></i></div>
        <div class="info"><h4>Total Classes</h4><p>{{ $counts['classes'] }}</p>
            <span><a href="{{ route('admin.classes.index') }}">View all</a></span></div>
    </div>
    <div class="total-cart sub">
        <div class="icon"><i class="fa-solid fa-book"></i></div>
        <div class="info"><h4>Total Subjects</h4><p>{{ $counts['subjects'] }}</p>
            <span><a href="{{ route('admin.subjects.index') }}">View all</a></span></div>
    </div>
</div>
