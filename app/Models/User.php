<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'username', 'email', 'password', 'role'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function isAdmin(): bool   { return $this->role === 'admin'; }
    public function isTeacher(): bool { return $this->role === 'teacher'; }
    public function isStudent(): bool { return $this->role === 'student'; }

    public function teacher(): HasOne { return $this->hasOne(Teacher::class); }
    public function student(): HasOne { return $this->hasOne(Student::class); }
    public function todos(): HasMany  { return $this->hasMany(Todo::class); }

    /** Where this user lands after login. */
    public function homeRoute(): string
    {
        return match ($this->role) {
            'admin' => route('admin.dashboard'),
            'teacher' => route('teacher.dashboard'),
            default => route('student.classes.index'),
        };
    }

    public function unreadAnnouncementCount(): int
    {
        if (!$this->isStudent() || !$this->student) {
            return 0;
        }

        return Announcement::visibleTo($this->student)
            ->whereDoesntHave('readers', fn ($q) => $q->where('users.id', $this->id))
            ->count();
    }
}
