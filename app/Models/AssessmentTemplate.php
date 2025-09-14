<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentTemplate extends Model
{
    //
    protected $fillable = [
        'name',
        'level_id',
        'period_id',
        'structure',
        'created_by',
    ];

    protected $casts = [
        'structure' => 'array',
    ];

    public function level()
    {
        return $this->belongsTo(Level::class);
    }

    public function period()
    {
        return $this->belongsTo(Period::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assessments()
    {
        return $this->hasMany(Assessment::class);
    }
}
