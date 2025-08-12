<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductBrand extends Model
{
    use HasFactory;

    // Fillable fields according to your migration
    protected $fillable = [
        'name',
        'slug',
        'logo',
        'series',
        'website',
        'description',
        'sort_order',
        'meta_title',
        'meta_description',
        'status',
    ];

    // Cast series JSON to array and sort_order as int
    protected $casts = [
        'series'     => 'array',
        'sort_order' => 'integer',
    ];

    // Default attribute values, if needed
    protected $attributes = [
        'status' => 'active',
        'sort_order' => 0,
    ];

    /**
     * Scope to get only active brands
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to order brands by sort_order then name
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Scope to only brands that have active products
     */
    public function scopeHasProducts(Builder $query): Builder
    {
        return $query->whereHas('products', fn($q) => $q->active());
    }

    /**
     * Relationship: a brand has many products
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
