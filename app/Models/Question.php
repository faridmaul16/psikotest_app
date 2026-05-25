<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Question extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id', 'question_text', 'question_image',
        'question_type', 'time_limit', 'point', 'difficulty',
        'explanation', 'sort_order', 'is_active', 'created_by',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function category()
    {
        return $this->belongsTo(TestCategory::class, 'category_id');
    }

    public function options()
    {
        return $this->hasMany(QuestionOption::class)->orderBy('sort_order');
    }

    public function correctOption()
    {
        return $this->hasOne(QuestionOption::class)->where('is_correct', true);
    }

    public function answers()
    {
        return $this->hasMany(CandidateAnswer::class);
    }

    public function getDifficultyLabelAttribute(): string
    {
        return match($this->difficulty) {
            1 => 'Mudah',
            2 => 'Sedang',
            3 => 'Sulit',
            default => 'Sedang',
        };
    }
}
