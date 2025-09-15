<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classes extends Model
{
    protected $table = 'classes';
    protected $fillable = [
        'name',
        'level_id',
        'teacher_id',
        'class_president_id',
        'schedule',
        'capacity',
        'location',
        'period_id',
    ];

    protected $casts = [
        'schedule' => 'json',
    ];

    public function level()
    {
        return $this->belongsTo(Level::class)->orderBy('order', 'asc');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function classPresident()
    {
        return $this->belongsTo(Student::class, 'class_president_id');
    }

    public function period()
    {
        return $this->belongsTo(Period::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'class_id');
    }

    public function assessments()
    {
        return $this->hasMany(Assessment::class);
    }
}
