<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvitationLog extends Model
{
    protected $fillable = [
        'session_candidate_id', 'email_to', 'type', 'status', 'sent_at',
    ];

    protected $casts = ['sent_at' => 'datetime'];

    public function sessionCandidate()
    {
        return $this->belongsTo(SessionCandidate::class);
    }
}
