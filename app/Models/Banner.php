<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Banner extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'banners';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'type',
        'bg_image',
        'content', // Rich text content (HTML)
        'button_text', // Separate button text field
        'link', // Separate link field
        'status',
        'sort_order',
        'start_date',
        'end_date',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    /**
     * Scope a query to only include active banners.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to banners of a given type.
     */
    public function scopeType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    /**
     * Scope a query to banners that are currently valid by date.
     */
    public function scopeValidNow(Builder $query): Builder
    {
        $now = Carbon::now();

        return $query
            ->where(function ($q) use ($now) {
                $q->whereNull('start_date')->orWhere('start_date', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', $now);
            });
    }

    /**
     * Check if the banner is currently valid (active + date range).
     */
    public function isCurrentlyValid(): bool
    {
        $now = now();

        return $this->status === 'active'
            && (is_null($this->start_date) || $this->start_date->lte($now))
            && (is_null($this->end_date) || $this->end_date->gte($now));
    }
}
