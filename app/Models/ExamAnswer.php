<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamAnswer extends Model
{
    protected $fillable = [
        'exam_attempt_id',
        'question_id',
        'user_answer',
        'work_shown',
        'correct',
        'flagged',
    ];

    protected $casts = [
        'correct' => 'boolean',
        'flagged' => 'boolean',
    ];

    // Relationships
    public function attempt(): BelongsTo
    {
        return $this->belongsTo(ExamAttempt::class, 'exam_attempt_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    // Scopes
    public function scopeAnswered($query)
    {
        return $query->whereNotNull('user_answer')->where('user_answer', '!=', '');
    }

    public function scopeFlagged($query)
    {
        return $query->where('flagged', true);
    }

    public function scopeCorrect($query)
    {
        return $query->where('correct', true);
    }

    // Methods
    public function isAnswered(): bool
    {
        return !empty($this->user_answer);
    }

    public function isFlagged(): bool
    {
        return $this->flagged;
    }

    public function isCorrect(): bool
    {
        return $this->correct === true;
    }
}
