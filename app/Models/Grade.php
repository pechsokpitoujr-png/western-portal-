<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Grade extends Model
{
    public const CURRENT_TERM = 'Term 2';
    public const TERMS = ['Term 1', 'Term 2'];

    protected $fillable = ['student_id', 'subject_id', 'term', 'attendance', 'assignment', 'midterm', 'final'];

    public function student(): BelongsTo { return $this->belongsTo(Student::class); }
    public function subject(): BelongsTo { return $this->belongsTo(Subject::class); }

    /** Total /100 - null until all four parts are entered. */
    public function getTotalAttribute(): ?int
    {
        foreach (['attendance', 'assignment', 'midterm', 'final'] as $part) {
            if ($this->{$part} === null) {
                return null;
            }
        }
        return $this->attendance + $this->assignment + $this->midterm + $this->final;
    }

    /** ['letter' => 'A', 'points' => 4.0] or null (replaces gradeOf() in data.js) */
    public function getScaleAttribute(): ?array
    {
        $t = $this->total;
        if ($t === null) return null;
        if ($t >= 85) return ['letter' => 'A',  'points' => 4.0];
        if ($t >= 80) return ['letter' => 'B+', 'points' => 3.5];
        if ($t >= 70) return ['letter' => 'B',  'points' => 3.0];
        if ($t >= 65) return ['letter' => 'C+', 'points' => 2.5];
        if ($t >= 50) return ['letter' => 'C',  'points' => 2.0];
        return ['letter' => 'F', 'points' => 0.0];
    }
}
