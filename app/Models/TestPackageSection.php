<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestPackageSection extends Model
{
    protected $fillable = [
        'package_id', 'category_id',
        'question_count', 'duration', 'sort_order',
    ];

    public function package()
    {
        return $this->belongsTo(TestPackage::class, 'package_id');
    }

    public function category()
    {
        return $this->belongsTo(TestCategory::class, 'category_id');
    }
}
