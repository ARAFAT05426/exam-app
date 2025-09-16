<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_category_id',
        'product_brand_id',
        'name',
        'slug',
        'sku',
        'series',
        'short_description',
        'description',
        'price',
        'discount',
        'discount_type',
        'stock',
        'image',
        'gallery_images',
        'status',
        'highlight',
        'views',
        'sales',
        'weight',
        'length',
        'width',
        'height',
        'options',
        'variations',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected $casts = [
        'price'           => 'decimal:2',
        'discount'        => 'decimal:2',
        'weight'          => 'decimal:2',
        'length'          => 'decimal:2',
        'width'           => 'decimal:2',
        'height'          => 'decimal:2',
        'gallery_images'  => 'array',
        'options'         => 'array',
        'variations'      => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(ProductBrand::class, 'product_brand_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        if (! $term || strlen($term) < 2) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
                ->orWhere('sku', 'like', "%{$term}%")
                ->orWhereRelation('category', 'name', 'like', "%{$term}%")
                ->orWhereRelation('brand', 'name', 'like', "%{$term}%");
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('stock', '>', 0)
            ->where('status', '!=', 'out_of_stock');
    }

    public function scopeActiveInStock(Builder $query): Builder
    {
        return $query->active()->inStock();
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
