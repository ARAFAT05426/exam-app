<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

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
        'title',
        'slug',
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
        // Added calculation to casts
        'calculation' => 'string',
    ];

    /**
     * Get the package that owns the question.
     */
    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    /**
     * Scope a query to only include active questions.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Generate a unique slug for the question.
     */
    public static function generateUniqueSlug($title)
    {
        $slug = Str::slug($title);
        $original = $slug;
        $count = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = "{$original}-{$count}";
            $count++;
        }

        return $slug;
    }

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($question) {
            if (empty($question->slug) && !empty($question->title)) {
                $question->slug = static::generateUniqueSlug($question->title);
            }
        });
    }
}
