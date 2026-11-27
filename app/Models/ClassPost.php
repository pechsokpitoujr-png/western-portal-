<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassPost extends Model
{
    protected $fillable = ['school_class_id', 'user_id', 'text'];

    public function schoolClass(): BelongsTo { return $this->belongsTo(SchoolClass::class); }
}
