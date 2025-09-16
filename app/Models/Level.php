<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    protected $fillable = [
        'name',
        'description',
        'assessment_structure',
        'category',
        'order',
        'use_daily_score',
        'passing_rules'
    ];

    protected $casts = [
        'assessment_structure' => 'json',
        'use_daily_score' => 'boolean',
        'passing_rules' => 'json',
        // 'assessment_structure' => 'array',
    ];

    public function classes()
    {
        return $this->hasMany(Classes::class);
    }
}
