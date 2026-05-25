<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CandidateAnswer extends Model
{
    protected $fillable = [
        'session_candidate_id', 'question_id', 'selected_option_id',
        'essay_answer', 'likert_value', 'is_correct',
        'score_earned', 'time_spent', 'answered_at', 'disc_p_option_id', 'disc_k_option_id',
    ];

    protected $casts = [
        'is_correct'    => 'boolean',
        'score_earned'  => 'decimal:2',
        'answered_at'   => 'datetime',
    ];

    public function sessionCandidate()
    {
        return $this->belongsTo(SessionCandidate::class);
    }

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function selectedOption()
    {
        return $this->belongsTo(QuestionOption::class, 'selected_option_id');
    }

    public function discPOption()
    {
        return $this->belongsTo(QuestionOption::class, 'disc_p_option_id');
    }

    public function discKOption()
    {
        return $this->belongsTo(QuestionOption::class, 'disc_k_option_id');
    }
}