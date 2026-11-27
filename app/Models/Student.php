<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = ['user_id', 'student_code', 'major_id', 'phone', 'status'];

    public function user(): BelongsTo  { return $this->belongsTo(User::class); }
    public function major(): BelongsTo { return $this->belongsTo(Major::class); }
    public function grades(): HasMany  { return $this->hasMany(Grade::class); }
    public function attendances(): HasMany { return $this->hasMany(Attendance::class); }

    public function classes(): BelongsToMany
    {
        return $this->belongsToMany(SchoolClass::class, 'class_student', 'student_id', 'school_class_id');
    }

    /** Enrolled classes that the school has marked Active (ready to show). */
    public function activeClasses(): BelongsToMany
    {
        return $this->classes()->where('school_classes.status', 'Active');
    }

    public function getNameAttribute(): string  { return $this->user->name ?? ''; }
    public function getEmailAttribute(): string { return $this->user->email ?? ''; }
}
