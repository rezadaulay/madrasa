<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    protected $fillable = [
        'assessment_template_id',
        'student_id',
        'class_id',
        'period_id',
        'scores',
        'final_score',
        'predicate',
        'notes',
    ];

    protected $casts = [
        'scores' => 'array',
    ];

    public function assessmentTemplate()
    {
        return $this->belongsTo(AssessmentTemplate::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function class()
    {
        return $this->belongsTo(Classes::class);
    }

    public function period()
    {
        return $this->belongsTo(Period::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
