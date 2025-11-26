<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'package_id',
        'status',
        'started_at',
        'paused_at',
        'submitted_at',
        'total_time_spent',
        'total_points',
        'score',
        'percentage',
        'passed',
        'marked_questions',
        'answered_questions',
        'failed_questions',
        'questions',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'paused_at' => 'datetime',
        'submitted_at' => 'datetime',
        'marked_questions' => 'array',
        'answered_questions' => 'array',
        'failed_questions' => 'array',
        'questions' => 'array',
        'score' => 'decimal:2',
        'percentage' => 'decimal:2',
        'passed' => 'boolean',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function questions()
    {
        return $this->hasMany(Question::class);
    }
}
