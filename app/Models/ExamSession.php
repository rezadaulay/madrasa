<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Observers\ExamSessionObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

#[ObservedBy(ExamSessionObserver::class)]
class ExamSession extends Model
{
    protected $fillable = [
        'class_id',
        'name',
        'status',
        'teacher_id',
        'session_date',
        'notes',
        'created_by',
        'level_id',
        'supervisor_id',
        'status' => 'string',
    ];

    protected $casts = [
        'session_date' => 'date',
    ];

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'supervisor_id');
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'teacher_id');
    }

    public function classModel(): BelongsTo
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class, 'exam_session_id');
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function isFinished(): bool
    {
        return $this->status === 'finished';
    }

}
