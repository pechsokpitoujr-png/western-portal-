<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    protected $fillable = ['code', 'name', 'major_id', 'credit_hours', 'teacher_id', 'status'];

    public function major(): BelongsTo   { return $this->belongsTo(Major::class); }
    public function teacher(): BelongsTo { return $this->belongsTo(Teacher::class); }
    public function grades(): HasMany    { return $this->hasMany(Grade::class); }
}
