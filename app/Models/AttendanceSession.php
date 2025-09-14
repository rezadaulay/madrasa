<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceSession extends Model
{
    //
    protected $fillable = [
        'class_id',
        'session_date',
        'recorded_by',
        'notes',
    ];

    public function class()
    {
        return $this->belongsTo(Classes::class);
    }

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function assessments()
    {
        return $this->hasMany(Assessment::class);
    }
}
