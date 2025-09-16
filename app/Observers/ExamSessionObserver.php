<?php

namespace App\Observers;

use App\Models\ExamSession;
use App\Models\Assessment;
use App\Models\AttendanceSession;
use App\Models\Attendance;
use App\Services\AssessmentCalculator;
use Carbon\Carbon;

class ExamSessionObserver
{
    public function creating(ExamSession $examSession): void
    {
        $class = $examSession->classModel;
        if (!$class) return;

        $examSession->created_by = auth()->user()->id;
        $examSession->level_id = $class->level_id;
    }

    /**
     * Handle the ExamSession "created" event.
     */
    public function created(ExamSession $session): void
    {
        $class = $session->classModel;
        if (!$class) return;

        // isi level otomatis sesuai kelas
        $session->level_id = $class->level_id;
        $session->teacher_id = $class->teacher_id;
        $session->saveQuietly();

        $students = $class->students()->get();

        $totalSessions = AttendanceSession::where('class_id', $class->id)
            ->whereDate('session_date', '<=', $session->session_date)
            ->count();

        foreach ($students as $student) {
            $presentCount = Attendance::whereHas('attendanceSession', function ($q) use ($class, $session) {
                    $q->where('class_id', $class->id)
                      ->whereDate('session_date', '<=', $session->session_date);
                })
                ->where('student_id', $student->id)
                ->where('status', 'hadir')
                ->count();

            $izinCount = Attendance::whereHas('attendanceSession', function ($q) use ($class, $session) {
                    $q->where('class_id', $class->id)
                      ->whereDate('session_date', '<=', $session->session_date);
                })
                ->where('student_id', $student->id)
                ->where('status', 'izin')
                ->count();

            $alpaCount = Attendance::whereHas('attendanceSession', function ($q) use ($class, $session) {
                    $q->where('class_id', $class->id)
                      ->whereDate('session_date', '<=', $session->session_date);
                })
                ->where('student_id', $student->id)
                ->where('status', 'alpa')
                ->count();

            $percent = $totalSessions
                ? round($presentCount / $totalSessions * 100, 1)
                : 0;

            $assessment = Assessment::create([
                'exam_session_id' => $session->id,
                'student_id' => $student->id,
                'class_id' => $class->id,
                'level_id' => $session->level_id,
                'period_id' => $class->period_id,
                'scores' => [],
                'daily_score' => null,
                'exam_score' => null,
                'average_score' => null,
                'predicate' => null,
                'notes' => null,
                'created_by' => $session->created_by,
                'attendance_total' => $totalSessions,
                'attendance_present' => $presentCount,
                'attendance_izin' => $izinCount,
                'attendance_alpa' => $alpaCount,
                'attendance_percentage' => $percent,
            ]);

            // rapikan perhitungan awal via service
            AssessmentCalculator::updateAssessment($assessment, $assessment->toArray());
        }
    }

    /**
     * Handle the ExamSession "updated" event.
     */
    public function updated(ExamSession $examSession): void
    {
        //
    }

    /**
     * Handle the ExamSession "deleted" event.
     */
    public function deleted(ExamSession $examSession): void
    {
        //
    }

    /**
     * Handle the ExamSession "restored" event.
     */
    public function restored(ExamSession $examSession): void
    {
        //
    }

    /**
     * Handle the ExamSession "force deleted" event.
     */
    public function forceDeleted(ExamSession $examSession): void
    {
        //
    }
}
