<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'order',
        'description',
        'status',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function packages()
    {
        return $this->hasMany(Package::class);
    }




    public function getMetaTitleAttribute(): string
    {
        return $this->name . ' | ' . config('app.name');
    }

    public function getMetaDescriptionAttribute(): string
    {
        return $this->description ?? "Bekijk onze categorie {$this->name} op " . config('app.name') . ".";
    }

    public function getMetaKeywordsAttribute(): string
    {
        return "{$this->name}, categorie, " . config('app.name');
    }

    public function getCanonicalUrlAttribute(): string
    {
        return url('/' . $this->slug);
    }

    public function getMetaRobotsAttribute(): string
    {
        return 'index,follow';
    }




    public function getOgTypeAttribute(): string
    {
        return 'website';
    }

    public function getOgTitleAttribute(): string
    {
        return $this->meta_title;
    }

    public function getOgDescriptionAttribute(): string
    {
        return $this->meta_description;
    }

    public function getOgImageAttribute(): ?string
    {
        return null;
    }




    public function getTwitterCardAttribute(): string
    {
        return 'summary_large_image';
    }

    public function getTwitterTitleAttribute(): string
    {
        return $this->meta_title;
    }

    public function getTwitterDescriptionAttribute(): string
    {
        return $this->meta_description;
    }

    public function getTwitterImageAttribute(): ?string
    {
        return $this->og_image;
    }

    public function getHeadScriptsAttribute(): string
    {
        return '';
    }

    public function getBodyScriptsAttribute(): string
    {
        return '';
    }
}
