<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $fillable = ['code', 'floor', 'seats', 'is_open', 'ac_on'];

    protected $casts = ['is_open' => 'boolean', 'ac_on' => 'boolean'];

    public function inspections(): HasMany
    {
        return $this->hasMany(RoomInspection::class);
    }
}
