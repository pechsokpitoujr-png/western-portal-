<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolClass extends Model
{
    protected $table = 'school_classes';

    protected $fillable = [
        'name', 'code', 'section', 'major_id', 'room_id', 'teacher_id', 'subject_id',
        'color', 'icon', 'status', 'lessons_total', 'lessons_done', 'course_status',
    ];

    public function major(): BelongsTo   { return $this->belongsTo(Major::class); }
    public function room(): BelongsTo    { return $this->belongsTo(Room::class); }
    public function teacher(): BelongsTo { return $this->belongsTo(Teacher::class); }
    public function subject(): BelongsTo { return $this->belongsTo(Subject::class); }
    public function schedules(): HasMany { return $this->hasMany(Schedule::class); }
    public function classworks(): HasMany { return $this->hasMany(Classwork::class); }
    public function posts(): HasMany     { return $this->hasMany(ClassPost::class); }
    public function lessons(): HasMany   { return $this->hasMany(Lesson::class); }
    public function attendances(): HasMany { return $this->hasMany(Attendance::class); }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'class_student', 'school_class_id', 'student_id');
    }

    /** Only classes the school has prepared and switched on. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where($this->qualifyColumn('status'), 'Active');
    }

    public function getProgressAttribute(): int
    {
        return $this->lessons_total > 0 ? (int) round($this->lessons_done / $this->lessons_total * 100) : 0;
    }
}
