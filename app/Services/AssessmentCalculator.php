<?php

namespace App\Services;

use App\Models\Assessment;

class AssessmentCalculator
{
    /**
     * Hitung rata-rata item (daily + exam / 2, atau hanya exam jika tidak pakai daily)
     */
    public static function calculateItemAverage(array $itemScores, bool $useDaily): ?float
    {
        $daily = $itemScores['daily'] ?? null;
        $exam  = $itemScores['exam'] ?? null;

        if ($useDaily) {
            if (!is_null($daily) && !is_null($exam)) {
                return round(($daily + $exam) / 2, 2);
            }
            return $exam ?? $daily;
        }

        return $exam;
    }

    /**
     * Hitung nilai ujian akhir berbasis groups + weights
     */
    public static function calculateExamScore(array $scores, array $structure, bool $useDaily): ?float
    {
        $total = 0.0;

        foreach ($structure as $group) {
            $itemAverages = [];
            foreach ($group['items'] as $item) {
                $code = $item['code'];
                if (!empty($scores[$code])) {
                    $avg = self::calculateItemAverage($scores[$code], $useDaily);
                    if (!is_null($avg)) {
                        $itemAverages[] = $avg;
                    }
                }
            }
            $groupAverage = count($itemAverages) ? array_sum($itemAverages) / count($itemAverages) : 0;
            $total += ($groupAverage * ($group['weight'] / 100));
        }

        return round($total, 2);
    }

    /**
     * Hitung rata-rata global (daily_score + exam_score / 2, atau exam_score saja)
     */
    public static function calculateAverage(?float $daily, ?float $exam, bool $useDaily): ?float
    {
        if ($useDaily && !is_null($daily) && !is_null($exam)) {
            return round(($daily + $exam) / 2, 2);
        }
        return $exam;
    }

    /**
     * Tentukan predicate dari nilai akhir
     */
    // public static function getPredicate(?float $score): ?string
    // {
    //     if (is_null($score)) return null;
    //     if ($score >= 90) return 'Istimewa';
    //     if ($score >= 75) return 'Baik';
    //     if ($score >= 60) return 'Cukup';
    //     return 'Kurang';
    // }

    public static function getPredicate(?float $score, float $attendancePercentage, array $rules = []): ?string
    {
        if (is_null($score)) return null;

        $minScore = $rules['min_average_score'] ?? 75;
        $minAttendance = $rules['min_attendance_percentage'] ?? 0;

        if ($score >= $minScore && $attendancePercentage >= $minAttendance) {
            return 'Lulus';
        }

        return 'Mengulang';
    }

    /**
     * Update assessment record dengan perhitungan otomatis
     */
    public static function updateAssessment(Assessment $assessment, array $data): Assessment
    {
        $structure = $assessment->examSession->level->assessment_structure ?? [];
        $useDaily  = $assessment->examSession->level->use_daily_score ?? true;

        $examScore = self::calculateExamScore($data['scores'] ?? [], $structure, $useDaily);

        // daily_score_global = rata-rata semua daily dari scores
        $dailyScores = [];
        foreach ($data['scores'] ?? [] as $code => $vals) {
            if (isset($vals['daily'])) {
                $dailyScores[] = (float) $vals['daily'];
            }
        }
        $dailyScore = count($dailyScores) ? round(array_sum($dailyScores) / count($dailyScores), 2) : null;

        $averageScore = self::calculateAverage($dailyScore, $examScore, $useDaily);

        $assessment->fill(array_merge($data, [
            'daily_score' => $dailyScore,
            'exam_score' => $examScore,  // rata-rata nilai harian dan ujian
            'average_score' => $averageScore, // rata-rata nilai exam dan kehadiran
            'predicate' => self::getPredicate($examScore, $data['attendance_percentage'] ?? 0, $assessment->level->passing_rules ?? []),
        ]));

        $assessment->save();

        return $assessment;
    }
}
