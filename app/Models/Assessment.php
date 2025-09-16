<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Assessment extends Model
{
    protected $fillable = [
        'exam_session_id',
        'student_id',
        'level_id',
        'class_id',
        'period_id',
        'scores', // JSON
        // 'final_score',
        'predicate',
        'notes',
        'created_by',
        'attendance_total',
        'attendance_present',
        'attendance_percentage',
        'daily_score',
        'exam_score',
        'average_score',
        'attendance_izin',
        'attendance_alpa',
    ];

    protected $casts = [
        'scores' => 'array',
    ];

    public function examSession(): BelongsTo
    {
        return $this->belongsTo(ExamSession::class, 'exam_session_id');
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function class(): BelongsTo
    {
        return $this->belongsTo(Classes::class);
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(Period::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // // Compute final score from level->assessment_structure
    // public static function calculateFinalFromStructure(array $scores, array $structure): float
    // {
    //     $total = 0.0;
    //     foreach ($structure as $group) {
    //         $groupScores = [];
    //         foreach ($group['items'] as $item) {
    //             $code = $item['code'];
    //             if (isset($scores[$code]) && is_numeric($scores[$code])) {
    //                 $groupScores[] = (float) $scores[$code];
    //             }
    //         }
    //         $avg = count($groupScores) ? array_sum($groupScores) / count($groupScores) : 0;
    //         $total += ($avg * ($group['weight'] / 100));
    //     }
    //     return round($total, 2);
    // }

    // public static function getPredicate(float $score): string
    // {
    //     if ($score >= 85) return 'Istimewa';
    //     if ($score >= 70) return 'Baik';
    //     return 'Cukup';
    // }

    // public static function calculateAverage(?float $daily, ?float $exam, bool $useDaily): ?float
    // {
    //     if ($useDaily) {
    //         if (!is_null($daily) && !is_null($exam)) {
    //             return round(($daily + $exam) / 2, 2);
    //         }
    //         return null;
    //     }

    //     return $exam;
    // }

    // custom kolom predicate
    // Nilai 90–95: "Istimewa"

    // Nilai 85–89: "Sangat Baik"

    // Nilai 77–85: "Baik"

    // Nilai 70–77: "Cukup"

    // Nilai di bawah 70: "Kurang"
    public static function getPredicate(float $score): string
    {
        if ($score >= 90 && $score <= 95) return 'Istimewa';
        if ($score >= 85 && $score <= 89) return 'Sangat Baik';
        if ($score >= 77 && $score <= 85) return 'Baik';
        if ($score >= 70 && $score <= 77) return 'Cukup';
        return 'Kurang';
    }
}
