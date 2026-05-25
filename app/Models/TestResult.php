<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestResult extends Model
{
    protected $fillable = [
        'session_candidate_id', 'total_score', 'max_score',
        'percentage', 'is_passed', 'recommendation',
        'category_scores', 'personality_profile',
        'hr_notes', 'strengths', 'weaknesses',
        'is_published', 'reviewed_by', 'reviewed_at',
    ];

    protected $casts = [
        'is_passed'           => 'boolean',
        'is_published'        => 'boolean',
        'category_scores'     => 'array',
        'personality_profile' => 'array',
        'reviewed_at'         => 'datetime',
        'total_score'         => 'decimal:2',
        'max_score'           => 'decimal:2',
        'percentage'          => 'decimal:2',
    ];

    public function sessionCandidate()
    {
        return $this->belongsTo(SessionCandidate::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function getRecommendationLabelAttribute(): string
    {
        return match($this->recommendation) {
            'highly_recommended' => 'Sangat Direkomendasikan',
            'recommended'        => 'Direkomendasikan',
            'consider'           => 'Pertimbangkan',
            'not_recommended'    => 'Tidak Direkomendasikan',
            default              => '-',
        };
    }

    public function getRecommendationColorAttribute(): string
    {
        return match($this->recommendation) {
            'highly_recommended' => 'green',
            'recommended'        => 'blue',
            'consider'           => 'yellow',
            'not_recommended'    => 'red',
            default              => 'gray',
        };
    }
}