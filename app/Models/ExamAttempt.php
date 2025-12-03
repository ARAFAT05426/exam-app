<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamAttempt extends Model
{
    protected $fillable = [
        'user_id',
        'package_id',
        'status',
        'completed_at',
        'time_spent',
        'total_points',
        'earned_points',
        'percentage',
        'passed',
    ];

    protected $casts = [
        'completed_at' => 'datetime',
        'time_spent' => 'integer',
        'total_points' => 'integer',
        'earned_points' => 'integer',
        'percentage' => 'decimal:2',
        'passed' => 'boolean',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(ExamAnswer::class);
    }

    // Scopes
    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    // Methods
    public function isInProgress(): bool
    {
        return $this->status === 'in_progress';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function getRemainingTime(): ?int
    {
        if (!$this->package->duration) {
            return null; // unlimited time
        }

        $totalSeconds = $this->package->duration * 60;
        return max(0, $totalSeconds - $this->time_spent);
    }

    public function reset(): void
    {
        $this->answers()->delete();

        $this->update([
            'time_spent' => 0,
            'status' => 'in_progress',
            'completed_at' => null,
            'earned_points' => 0,
            'total_points' => 0,
            'percentage' => 0,
            'passed' => null,
        ]);
    }

    public function complete(int $sessionSeconds): void
    {
        $totalSpent = $this->time_spent + $sessionSeconds;
        $questions = $this->package->questions;

        $correctPoints = 0;

        foreach ($questions as $question) {
            $answer = $this->answers()->where('question_id', $question->id)->first();

            if (!$answer) {
                continue;
            }

            $isCorrect = $question->isAnswerCorrect($answer->user_answer);
            $answer->update(['correct' => $isCorrect]);

            if ($isCorrect) {
                $correctPoints += $question->points;
            }
        }

        $totalPoints = $questions->sum('points');
        $percentage = $totalPoints > 0 ? ($correctPoints / $totalPoints) * 100 : 0;

        $this->update([
            'time_spent' => $totalSpent,
            'status' => 'completed',
            'completed_at' => now(),
            'earned_points' => $correctPoints,
            'total_points' => $totalPoints,
            'percentage' => round($percentage, 2),
            'passed' => $this->package->passing_score
                ? $percentage >= $this->package->passing_score
                : null,
        ]);
    }
}
