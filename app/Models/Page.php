<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Page extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'protected',
        'content',
        'secondary_content',

        // Core SEO
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'meta_robots',

        // Open Graph
        'og_type',
        'og_title',
        'og_description',
        'og_image',

        // Twitter
        'twitter_card',
        'twitter_title',
        'twitter_description',
        'twitter_image',

        // Scripts
        'head_scripts',
        'body_scripts',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'protected' => 'boolean',
        'content' => 'string',
        'secondary_content' => 'string',
        'meta_title' => 'string',
        'meta_description' => 'string',
        'meta_keywords' => 'string',
        'canonical_url' => 'string',
        'meta_robots' => 'string',
        'og_type' => 'string',
        'og_title' => 'string',
        'og_description' => 'string',
        'og_image' => 'string',
        'twitter_card' => 'string',
        'twitter_title' => 'string',
        'twitter_description' => 'string',
        'twitter_image' => 'string',
        'head_scripts' => 'string',
        'body_scripts' => 'string',
    ];

    /**
     * Get the route key for the model.
     * This allows using the slug in URLs like /pages/{slug}
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Scope a query to only include pages with a specific slug.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string  $slug
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeBySlug($query, string $slug)
    {
        return $query->where('slug', $slug);
    }
}
