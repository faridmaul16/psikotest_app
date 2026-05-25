<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TestPackage extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'code', 'description', 'thumbnail',
        'total_duration', 'randomize_questions',
        'show_result_to_candidate', 'allow_review',
        'passing_score', 'is_active', 'created_by',
    ];

    protected $casts = [
        'randomize_questions'      => 'boolean',
        'show_result_to_candidate' => 'boolean',
        'allow_review'             => 'boolean',
        'is_active'                => 'boolean',
    ];

    public function sections()
    {
        return $this->hasMany(TestPackageSection::class, 'package_id')
                    ->orderBy('sort_order');
    }

    public function sessions()
    {
        return $this->hasMany(TestSession::class, 'package_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getTotalQuestionsAttribute(): int
    {
        return $this->sections->sum('question_count');
    }
}