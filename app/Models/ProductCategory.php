<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ProductCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'image',
        'description',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'status',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Query Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('name');
    }

    public function scopeWithActiveProducts(Builder $query): Builder
    {
        return $query->whereHas('products', fn($q) => $q->active());
    }

    public function scopeActiveProducts(Builder $query): Builder
    {
        return $query->active()
            ->whereHas('products', fn($q) => $q->active()->inStock())
            ->with(['products' => fn($q) => $q->active()->inStock()]);
    }

    /*
    |--------------------------------------------------------------------------
    | Static Helpers
    |--------------------------------------------------------------------------
    */

    public static function getActiveHierarchy(): Collection
    {
        return self::activeProducts()
            ->whereNull('parent_id')
            ->with(['children' => fn($q) => $q->active()])
            ->ordered()
            ->get();
    }

    public static function nested($categories = null, int $level = 0, $excludeId = null): array
    {
        $categories = $categories ?? self::with('children')->whereNull('parent_id')->get();

        return $categories->reject(fn($cat) => $cat->id == $excludeId)
            ->map(function ($cat) use ($level, $excludeId) {
                $option = [
                    'value' => $cat->id,
                    'label' => str_repeat('— ', $level) . $cat->name,
                    'level' => $level,
                ];

                if ($cat->children->isNotEmpty()) {
                    $option['children'] = self::nested($cat->children, $level + 1, $excludeId);
                }

                return $option;
            })
            ->values()
            ->all();
    }
}
