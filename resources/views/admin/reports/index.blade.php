@extends('layouts.admin')
@section('title', 'Reports')
@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin/report.css') }}">
@endsection

@section('body')
<main>
    <div class="header">
        <h2>Reports</h2>
        <div class="right-side"><div class="account">{{ auth()->user()->name }}</div></div>
    </div>

    <div class="container">
        @include('admin.partials.stat-cards')
    </div>

    <div class="report-types">
        <div class="report-type-card attendance">
            <div class="icon"><i class="fa-solid fa-user-graduate"></i></div>
            <div class="info"><h4>Student List</h4><p>All students with major, classes and status</p></div>
            <a class="generate-btn" href="{{ route('admin.reports.export', 'students') }}">Download CSV</a>
        </div>
        <div class="report-type-card attendance">
            <div class="icon"><i class="fa-solid fa-chalkboard-user"></i></div>
            <div class="info"><h4>Teacher List</h4><p>All teachers with department and contact</p></div>
            <a class="generate-btn" href="{{ route('admin.reports.export', 'teachers') }}">Download CSV</a>
        </div>
        <div class="report-type-card attendance">
            <div class="icon"><i class="fa-solid fa-school"></i></div>
            <div class="info"><h4>Class Report</h4><p>Classes, rooms, teachers and student counts</p></div>
            <a class="generate-btn" href="{{ route('admin.reports.export', 'classes') }}">Download CSV</a>
        </div>
        <div class="report-type-card attendance">
            <div class="icon"><i class="fa-solid fa-graduation-cap"></i></div>
            <div class="info"><h4>Grade Report</h4><p>Scores and letter grades for every student</p></div>
            <a class="generate-btn" href="{{ route('admin.reports.export', 'grades') }}">Download CSV</a>
        </div>
    </div>
</main>
@endsection
