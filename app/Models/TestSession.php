<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TestSession extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'package_id', 'session_name', 'session_code',
        'description', 'position_applied', 'department',
        'start_datetime', 'end_datetime', 'max_candidates',
        'status', 'proctor_name', 'instructions', 'created_by',
    ];

    protected $casts = [
        'start_datetime' => 'datetime',
        'end_datetime'   => 'datetime',
    ];

    public function package()
    {
        return $this->belongsTo(TestPackage::class, 'package_id');
    }

    public function candidates()
    {
        return $this->hasMany(SessionCandidate::class, 'session_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getIsActiveAttribute(): bool
    {
        return now()->between($this->start_datetime, $this->end_datetime)
            && $this->status === 'published';
    }

    public function getCompletedCandidatesCountAttribute(): int
    {
        return $this->candidates()->where('status', 'completed')->count();
    }
}