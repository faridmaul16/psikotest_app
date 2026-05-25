<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionCandidate extends Model
{
    protected $fillable = [
        'session_id', 'candidate_id', 'invitation_token',
        'status', 'invitation_sent_at', 'started_at',
        'completed_at', 'ip_address', 'user_agent',
        'tab_switch_count', 'notes',
    ];

    protected $casts = [
        'invitation_sent_at' => 'datetime',
        'started_at'         => 'datetime',
        'completed_at'       => 'datetime',
    ];

    public function session()
    {
        return $this->belongsTo(TestSession::class, 'session_id');
    }

    public function candidate()
    {
        return $this->belongsTo(User::class, 'candidate_id');
    }

    public function answers()
    {
        return $this->hasMany(CandidateAnswer::class);
    }

    public function result()
    {
        return $this->hasOne(TestResult::class);
    }

    public function getElapsedMinutesAttribute(): ?int
    {
        if (!$this->started_at) return null;
        $end = $this->completed_at ?? now();
        return (int) $this->started_at->diffInMinutes($end);
    }
}
