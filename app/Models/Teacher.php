<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Teacher extends Model
{
    protected $fillable = ['user_id', 'teacher_code', 'department', 'phone', 'room'];

    public function user(): BelongsTo        { return $this->belongsTo(User::class); }
    public function classes(): HasMany       { return $this->hasMany(SchoolClass::class); }

    /** Classes that are ready for the teacher (admin marked them Active). */
    public function activeClasses(): HasMany { return $this->classes()->where('school_classes.status', 'Active'); }
    public function subjects(): HasMany      { return $this->hasMany(Subject::class); }

    public function getNameAttribute(): string  { return $this->user->name ?? ''; }
    public function getEmailAttribute(): string { return $this->user->email ?? ''; }
}
