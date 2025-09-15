<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{

    // automate generate student number
    protected static function booted(): void
    {
        static::creating(function (Student $student) {
            $student->student_number = $student->generateStudentNumber();
        });
    }

    public function generateStudentNumber(): string
    {
        // [TAHUN MASUK][BULAN MASUK][NOMOR URUT 4 DIGIT]
        return date('Ymd').str_pad($this->count()+1, 4, '0', STR_PAD_LEFT); // 2025090001
    }



    // protected $table = 'students';
    protected $fillable = [
        'student_number',
        'full_name',
        'phone',
        'photo_url',
        'notes',
        'status',
        'class_id',
        'user_id',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function class()
    {
        return $this->belongsTo(Classes::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
