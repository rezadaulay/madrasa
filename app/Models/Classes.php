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
        'ketua_kelas_id',
        'schedule',
        'capacity',
        'location',
        'period_id',
    ];

    public function level()
    {
        return $this->belongsTo(Level::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    public function ketuaKelas()
    {
        return $this->belongsTo(User::class, 'ketua_kelas_id');
    }

    public function period()
    {
        return $this->belongsTo(Period::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function assessments()
    {
        return $this->hasMany(Assessment::class);
    }

    public function attendanceSessions()
    {
        return $this->hasMany(AttendanceSession::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
