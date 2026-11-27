<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Announcement extends Model
{
    public const CATEGORIES = [
        'exam'    => ['label' => 'Exam',         'icon' => 'fa-solid fa-file-pen',          'cls' => 'ic-blue',   'badge' => 'badge-blue'],
        'cancel'  => ['label' => 'Cancellation', 'icon' => 'fa-solid fa-ban',               'cls' => 'ic-red',    'badge' => 'badge-red'],
        'makeup'  => ['label' => 'Makeup Class', 'icon' => 'fa-solid fa-rotate',            'cls' => 'ic-green',  'badge' => 'badge-green'],
        'holiday' => ['label' => 'Holiday',      'icon' => 'fa-solid fa-umbrella-beach',    'cls' => 'ic-orange', 'badge' => 'badge-orange'],
        'general' => ['label' => 'General',      'icon' => 'fa-solid fa-bullhorn',          'cls' => 'ic-purple', 'badge' => 'badge-purple'],
    ];

    protected $fillable = ['category', 'title', 'body', 'school_class_id', 'event_date', 'event_time', 'room', 'author_name', 'user_id'];

    protected $casts = ['event_date' => 'date'];

    public function schoolClass(): BelongsTo { return $this->belongsTo(SchoolClass::class); }

    public function readers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'announcement_reads', 'announcement_id', 'user_id');
    }

    public function getCategoryInfoAttribute(): array
    {
        return self::CATEGORIES[$this->category] ?? self::CATEGORIES['exam'];
    }

    /** School-wide announcements + those for the classes the student is enrolled in. */
    public function scopeVisibleTo(Builder $query, Student $student): Builder
    {
        // Announcements for classes that are not ready yet stay hidden too.
        $classIds = $student->activeClasses()->pluck('school_classes.id');

        return $query->where(function ($q) use ($classIds) {
            $q->whereNull('school_class_id')->orWhereIn('school_class_id', $classIds);
        });
    }
}
