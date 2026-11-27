<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    public const STATUSES = [
        'P' => 'Present',
        'E' => 'Permission',
        'U' => 'Absent (no permission)',
    ];

    protected $fillable = ['school_class_id', 'student_id', 'date', 'status', 'recorded_by'];

    protected $casts = ['date' => 'date'];

    public function schoolClass(): BelongsTo { return $this->belongsTo(SchoolClass::class); }
    public function student(): BelongsTo     { return $this->belongsTo(Student::class); }
    public function recorder(): BelongsTo    { return $this->belongsTo(User::class, 'recorded_by'); }
}
