<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Page extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'slug',
        'content',
        'guarantee_warranty_images',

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
     */
    protected $casts = [
        'content'             => 'string',
        'meta_description'    => 'string',
        'meta_keywords'       => 'string',
        'og_description'      => 'string',
        'twitter_description' => 'string',
        'meta_robots'         => 'string',
        'og_type'             => 'string',
        'twitter_card'        => 'string',
        'head_scripts'        => 'string',
        'body_scripts'        => 'string',
    ];

    /**
     * Scope to find page by slug.
     */
    public function scopeBySlug($query, string $slug)
    {
        return $query->where('slug', $slug);
    }
}
