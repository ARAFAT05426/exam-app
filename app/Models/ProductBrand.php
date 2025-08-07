<?php

namespace App\Models;

use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class ProductBrand extends Model
{
    /** @use HasFactory<\Database\Factories\ProductBrandFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'logo',
        'website',
        'description',
        'sort_order',
        'meta_title',
        'meta_description',
        'status',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    // Scope to get only active brands
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to order brands by sort order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopeHasProducts($query): Builder
    {
        return $query->whereHas('products', fn($q) => $q->active());
    }
}
