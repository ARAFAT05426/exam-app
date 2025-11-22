<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'rating',
        'comment',
        'status',
        'ip_address',
    ];

    /**
     * Scope a query to only include active/approved reviews.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'approved');
    }
}
