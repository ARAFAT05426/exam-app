<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    protected $fillable = [
        'package_id',
        'order',
        'points',
        'estimated_time',
        'question_text',
        'context',
        'instructions',
        'type',
        'options',
        'answers',
        'calculation',
        'hint',
        'explanation',
        'difficulty',
        'status',
    ];

    protected $casts = [
        'order' => 'integer',
        'points' => 'integer',
        'estimated_time' => 'integer',
        'options' => 'array',
        'answers' => 'array',
    ];

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function examAnswers(): HasMany
    {
        return $this->hasMany(ExamAnswer::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
    public function isAnswerCorrect(string $userAnswer): bool
    {
        if (empty($userAnswer)) {
            return false;
        }

        $normalizedUserAnswer = strtolower(trim($userAnswer));

        $correctAnswers = collect($this->answers)->map(function ($answer) {
            return strtolower(trim($answer));
        });

        return $correctAnswers->contains($normalizedUserAnswer);
    }

    public function isMultipleChoice(): bool
    {
        return $this->type === 'multiple_choice';
    }

    public function isFillInTheBlank(): bool
    {
        return $this->type === 'fill_in_the_blank';
    }

    public function isCalculation(): bool
    {
        return $this->type === 'calculation';
    }
}
