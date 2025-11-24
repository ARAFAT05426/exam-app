<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Package extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * Mass assignable attributes.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'instructions',
        'features',
        'passing_score',
        'duration',
        'price',
        'billing_interval',
        'order',
        'status',
    ];

    /**
     * Attribute casting.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'passing_score' => 'decimal:2',
        'duration' => 'integer',
        'features' => 'array',
        'order' => 'integer',
        'category_id' => 'integer',
    ];

    /**
     * Relationship: Package belongs to a category.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relationship: Package has many questions.
     */
    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    /**
     * Scope a query to only include active packages.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include packages with a time limit.
     */
    public function scopeWithTimeLimit(Builder $query): Builder
    {
        return $query->whereNotNull('duration');
    }

    /**
     * Scope a query to only include packages with a passing score requirement.
     */
    public function scopeWithPassingScore(Builder $query): Builder
    {
        return $query->whereNotNull('passing_score');
    }

    /**
     * Accessor for formatted price.
     */
    public function getFormattedPriceAttribute(): string
    {
        return number_format($this->price, 2);
    }

    /**
     * Accessor for formatted passing score.
     */
    public function getFormattedPassingScoreAttribute(): string
    {
        return $this->passing_score ? number_format($this->passing_score, 2) . '%' : 'N/A';
    }

    /**
     * Accessor for formatted duration.
     */
    public function getFormattedDurationAttribute(): string
    {
        return $this->duration ? $this->duration . ' minutes' : 'No time limit';
    }

    /**
     * Mutator to automatically set the slug from the name.
     */
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }
}
