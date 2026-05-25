<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'email', 'phone', 'password', 'role',
        'department', 'position', 'is_active', 'avatar',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'is_active'         => 'boolean',
    ];

    public function isAdmin(): bool
    {
        return in_array($this->role, ['super_admin', 'hr_admin', 'hr_staff']);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isCandidate(): bool
    {
        return $this->role === 'candidate';
    }

    public function sessionCandidates()
    {
        return $this->hasMany(SessionCandidate::class, 'candidate_id');
    }

    public function createdPackages()
    {
        return $this->hasMany(TestPackage::class, 'created_by');
    }

    public function createdSessions()
    {
        return $this->hasMany(TestSession::class, 'created_by');
    }
}
