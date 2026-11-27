<?php

namespace App\Models;

use App\Support\Fmt;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Classwork extends Model
{
    public const TYPES = [
        'assignment' => ['icon' => 'fa-solid fa-clipboard-list', 'verb' => 'posted a new assignment', 'label' => 'Assignment'],
        'quiz'       => ['icon' => 'fa-solid fa-circle-question', 'verb' => 'posted a new quiz', 'label' => 'Quiz'],
        'material'   => ['icon' => 'fa-solid fa-book-open', 'verb' => 'posted new material', 'label' => 'Material'],
    ];

    protected $fillable = ['school_class_id', 'topic', 'title', 'type', 'posted_at', 'due_at', 'points', 'description'];

    protected $casts = ['posted_at' => 'date', 'due_at' => 'date'];

    public function schoolClass(): BelongsTo { return $this->belongsTo(SchoolClass::class); }

    public function getTypeInfoAttribute(): array
    {
        return self::TYPES[$this->type] ?? self::TYPES['assignment'];
    }

    /** Days until due (null = no due date). */
    public function getDueInAttribute(): ?int
    {
        return $this->due_at ? Fmt::daysFromToday($this->due_at) : null;
    }

    public function getDueLabelAttribute(): string
    {
        $n = $this->due_in;
        if ($n === null) return 'No due date';
        if ($n === 0) return 'Due today';
        if ($n === 1) return 'Due tomorrow';
        if ($n < 0) return 'Past due';
        return 'Due ' . Fmt::date($this->due_at);
    }
}
