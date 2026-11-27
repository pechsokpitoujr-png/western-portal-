<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    protected $fillable = ['user_id', 'classwork_id', 'title', 'date', 'time', 'done'];

    protected $casts = ['date' => 'date', 'done' => 'boolean'];

    /** pending | missed | done  (replaces statusOf() in todo.js) */
    public function getStatusAttribute(): string
    {
        if ($this->done) {
            return 'done';
        }

        $due = Carbon::parse($this->date->toDateString() . ' ' . ($this->time ?: '23:59'));

        return $due->isPast() ? 'missed' : 'pending';
    }
}
