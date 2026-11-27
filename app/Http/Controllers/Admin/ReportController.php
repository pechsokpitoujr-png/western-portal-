<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index', [
            'counts' => [
                'teachers' => Teacher::count(), 'students' => Student::count(),
                'classes' => SchoolClass::count(), 'subjects' => Subject::count(),
            ],
        ]);
    }

    /** Streams a CSV file (opens in Excel). */
    public function export(string $type): StreamedResponse
    {
        [$header, $rows] = match ($type) {
            'students' => [
                ['Student ID', 'Name', 'Email', 'Major', 'Classes', 'Status'],
                Student::with(['user', 'major', 'classes'])->orderBy('student_code')->get()->map(fn ($s) => [
                    $s->student_code, $s->name, $s->email, $s->major->name ?? '', $s->classes->pluck('name')->implode('; '), $s->status,
                ]),
            ],
            'teachers' => [
                ['Teacher ID', 'Name', 'Department', 'Email', 'Phone', 'Room'],
                Teacher::with('user')->orderBy('teacher_code')->get()->map(fn ($t) => [
                    $t->teacher_code, $t->name, $t->department, $t->email, $t->phone, $t->room,
                ]),
            ],
            'classes' => [
                ['Class', 'Code', 'Major', 'Room', 'Teacher', 'Students'],
                SchoolClass::with(['major', 'room', 'teacher.user'])->withCount('students')->orderBy('name')->get()->map(fn ($c) => [
                    $c->name, $c->code, $c->major->name ?? '', $c->room->code ?? '', $c->teacher->name ?? '', $c->students_count,
                ]),
            ],
            default => [
                ['Student ID', 'Student', 'Subject', 'Term', 'Attendance', 'Assignment', 'Midterm', 'Final', 'Total', 'Grade'],
                Grade::with(['student.user', 'subject'])->orderBy('term')->get()->map(fn ($g) => [
                    $g->student->student_code ?? '', $g->student->name ?? '', $g->subject->name ?? '', $g->term,
                    $g->attendance, $g->assignment, $g->midterm, $g->final, $g->total, $g->scale['letter'] ?? '',
                ]),
            ],
        };

        return response()->streamDownload(function () use ($header, $rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows Khmer/accents correctly
            fputcsv($out, $header);
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, "{$type}-report-" . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
