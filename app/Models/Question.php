<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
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
        'difficulty',
        'hint',
        'explanation',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'options' => 'array',
        'answers' => 'array',
        'order' => 'integer',
        'points' => 'integer',
        'estimated_time' => 'integer',
        'context' => 'string',
        'instructions' => 'string',
        'calculation' => 'string',
        'hint' => 'string',
        'explanation' => 'string',
    ];

    /**
     * Get the package that owns the question.
     */
    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function attempt()
    {
        return $this->belongsTo(ExamAttempt::class, 'exam_attempt_id');
    }

    /**
     * Scope a query to only include active questions.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
