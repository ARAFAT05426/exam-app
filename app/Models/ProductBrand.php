<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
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
}
