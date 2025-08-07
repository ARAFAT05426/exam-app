<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroSlide extends Model
{
    use HasFactory;

    protected $fillable = [
        'bg_image',        // primary
        'heading',         // optional
        'sub_heading',
        'description',
        'button_text',
        'link',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    /**
     * Scope a query to only include active slides.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to order slides by their sort order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    /**
     * Accessor: Get the full URL for the background image.
     */
    public function getBgImageUrlAttribute(): ?string
    {
        return $this->bg_image ? asset($this->bg_image) : null;
    }

    /**
     * Determine if the slide has a call-to-action button.
     */
    public function hasButton(): bool
    {
        return filled($this->button_text) && filled($this->button_link);
    }

    /**
     * Determine if the slide has textual content.
     */
    public function hasContent(): bool
    {
        return filled($this->heading) || filled($this->sub_heading) || filled($this->description);
    }
}
