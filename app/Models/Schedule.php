<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    public const DAYS = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];

    protected $fillable = ['school_class_id', 'day', 'start_time', 'end_time', 'room_id'];

    public function schoolClass(): BelongsTo { return $this->belongsTo(SchoolClass::class); }
    public function room(): BelongsTo        { return $this->belongsTo(Room::class); }
}
