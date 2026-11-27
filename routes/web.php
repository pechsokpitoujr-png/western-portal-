<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\Student;
use App\Http\Controllers\Teacher;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public: login / logout
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return Auth::check() ? redirect(Auth::user()->homeRoute()) : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Admin area  (/admin/...)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', RoleMiddleware::class . ':admin'])
    ->prefix('admin')->name('admin.')->group(function () {

        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('teachers', Admin\TeacherController::class)->except('show');
        Route::resource('students', Admin\StudentController::class)->except('show');
        Route::resource('classes', Admin\SchoolClassController::class)
            ->parameters(['classes' => 'schoolClass'])->except('show');
        Route::resource('subjects', Admin\SubjectController::class)->except('show');

        // Weekly timetable + changes (cancel / makeup) + holidays
        Route::get('schedule', [Admin\ScheduleController::class, 'index'])->name('schedule.index');
        Route::get('schedule/create', [Admin\ScheduleController::class, 'create'])->name('schedule.create');
        Route::post('schedule', [Admin\ScheduleController::class, 'store'])->name('schedule.store');
        Route::delete('schedule/{schedule}', [Admin\ScheduleController::class, 'destroy'])->name('schedule.destroy');

        Route::get('schedule-changes', [Admin\ScheduleChangeController::class, 'index'])->name('changes.index');
        Route::post('schedule-changes', [Admin\ScheduleChangeController::class, 'store'])->name('changes.store');
        Route::delete('schedule-changes/{change}', [Admin\ScheduleChangeController::class, 'destroy'])->name('changes.destroy');
        Route::post('holidays', [Admin\ScheduleChangeController::class, 'storeHoliday'])->name('holidays.store');
        Route::delete('holidays/{holiday}', [Admin\ScheduleChangeController::class, 'destroyHoliday'])->name('holidays.destroy');

        // Room control
        Route::get('rooms', [Admin\RoomController::class, 'index'])->name('rooms.index');
        Route::post('rooms', [Admin\RoomController::class, 'store'])->name('rooms.store');
        Route::patch('rooms/{room}/toggle/{what}', [Admin\RoomController::class, 'toggle'])
            ->whereIn('what', ['door', 'ac'])->name('rooms.toggle');
        Route::post('rooms/{room}/inspection', [Admin\RoomController::class, 'inspect'])->name('rooms.inspect');

        // Announcements
        Route::resource('announcements', Admin\AnnouncementController::class)->only(['index', 'create', 'store', 'destroy']);

        // Reports (+ CSV downloads)
        Route::get('reports', [Admin\ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export/{type}', [Admin\ReportController::class, 'export'])
            ->whereIn('type', ['students', 'teachers', 'grades', 'classes'])->name('reports.export');
    });

/*
|--------------------------------------------------------------------------
| Teacher area  (/teacher/...)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', RoleMiddleware::class . ':teacher'])
    ->prefix('teacher')->name('teacher.')->group(function () {

        Route::get('/', [Teacher\DashboardController::class, 'index'])->name('dashboard');
        Route::get('classes', [Teacher\ClassController::class, 'index'])->name('classes.index');
        Route::get('students', [Teacher\StudentController::class, 'index'])->name('students.index');

        Route::get('attendance', [Teacher\AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('attendance', [Teacher\AttendanceController::class, 'store'])->name('attendance.store');
        Route::get('attendance/class/{schoolClass}', [Teacher\AttendanceController::class, 'show'])->name('attendance.class');
        Route::get('attendance/tracker', [Teacher\AttendanceController::class, 'tracker'])->name('attendance.tracker');
        Route::get('attendance/student/{student}', [Teacher\AttendanceController::class, 'student'])->name('attendance.student');

        Route::get('my-classes', [Teacher\MyClassController::class, 'index'])->name('myclasses.index');
        Route::get('my-classes/{schoolClass}', [Teacher\MyClassController::class, 'show'])->name('myclasses.show');
        Route::post('my-classes/{schoolClass}/posts', [Teacher\MyClassController::class, 'storePost'])->name('myclasses.posts.store');
        Route::post('my-classes/{schoolClass}/classwork', [Teacher\MyClassController::class, 'storeClasswork'])->name('myclasses.classwork.store');

        Route::get('grades', [Teacher\GradeController::class, 'index'])->name('grades.index');
        Route::get('grades/class/{schoolClass}', [Teacher\GradeController::class, 'showClass'])->name('grades.class');
        Route::post('grades/save-class', [Teacher\GradeController::class, 'saveClass'])->name('grades.save-class');
        Route::patch('grades/{grade}', [Teacher\GradeController::class, 'update'])->name('grades.update');

        // Study reports: overview -> open one course -> update the weekly report / review past reports
        Route::get('reports', [Teacher\ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/{schoolClass}', [Teacher\ReportController::class, 'show'])->name('reports.show');
        Route::patch('reports/{schoolClass}', [Teacher\ReportController::class, 'update'])->name('reports.update');

        // Weekly report entries: notes, follow-up for next week and progress sync
        Route::post('reports/{schoolClass}/lessons', [Teacher\LessonController::class, 'store'])->name('reports.lessons.store');
        Route::patch('reports/lessons/{lesson}', [Teacher\LessonController::class, 'toggle'])->name('reports.lessons.toggle');
        Route::post('reports/lessons/{lesson}/prepare-next', [Teacher\LessonController::class, 'prepareNext'])->name('reports.lessons.prepare-next');
        Route::delete('reports/lessons/{lesson}', [Teacher\LessonController::class, 'destroy'])->name('reports.lessons.destroy');

        Route::get('schedule', [Teacher\ScheduleController::class, 'index'])->name('schedule.index');
    });

/*
|--------------------------------------------------------------------------
| Student area  (/student/...)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', RoleMiddleware::class . ':student'])
    ->prefix('student')->name('student.')->group(function () {

        Route::get('classes', [Student\ClassController::class, 'index'])->name('classes.index');
        Route::get('classes/{schoolClass}', [Student\ClassController::class, 'show'])->name('classes.show');

        Route::get('todos', [Student\TodoController::class, 'index'])->name('todos.index');
        Route::post('todos', [Student\TodoController::class, 'store'])->name('todos.store');
        Route::patch('todos/{todo}/toggle', [Student\TodoController::class, 'toggle'])->name('todos.toggle');
        Route::delete('todos/finished', [Student\TodoController::class, 'clearDone'])->name('todos.clear');
        Route::delete('todos/{todo}', [Student\TodoController::class, 'destroy'])->name('todos.destroy');
        Route::post('classwork/{classwork}/todo', [Student\TodoController::class, 'fromClasswork'])->name('todos.fromClasswork');

        Route::get('grades', [Student\GradeController::class, 'index'])->name('grades.index');
        Route::get('schedule', [Student\ScheduleController::class, 'index'])->name('schedule.index');

        Route::get('announcements', [Student\AnnouncementController::class, 'index'])->name('announcements.index');
        Route::post('announcements/read-all', [Student\AnnouncementController::class, 'readAll'])->name('announcements.readAll');
        Route::post('announcements/{announcement}/read', [Student\AnnouncementController::class, 'read'])->name('announcements.read');
    });
