<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestCategory extends Model
{
    protected $fillable = [
        'name', 'code', 'description', 'icon', 'color',
        'scoring_type', 'sort_order', 'is_active', 'created_by',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function questions()
    {
        return $this->hasMany(Question::class, 'category_id');
    }

    public function packageSections()
    {
        return $this->hasMany(TestPackageSection::class, 'category_id');
    }

    public function activeQuestions()
    {
        return $this->questions()->where('is_active', true);
    }
}