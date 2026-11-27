<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduleChange extends Model
{
    protected $fillable = ['school_class_id', 'type', 'date', 'start_time', 'end_time', 'room_id', 'note'];

    protected $casts = ['date' => 'date'];

    public function schoolClass(): BelongsTo { return $this->belongsTo(SchoolClass::class); }
    public function room(): BelongsTo        { return $this->belongsTo(Room::class); }
}
