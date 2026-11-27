<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lesson extends Model
{
    public const PLANNED = 'planned';
    public const DONE = 'done';

    protected $fillable = [
        'school_class_id', 'week_start', 'topic', 'notes', 'follow_up', 'status', 'done_at',
    ];

    protected $casts = [
        'week_start' => 'date',
        'done_at' => 'date',
    ];

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function getIsDoneAttribute(): bool
    {
        return $this->status === self::DONE;
    }
}
