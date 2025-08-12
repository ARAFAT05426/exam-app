<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\SiteSetting
 *
 * @property string $site_name
 * @property string $email
 * @property string $phone
 * @property string|null $customer_care_phone
 * @property string|null $hotline_number
 * @property string|null $whatsapp_number
 * @property string $address
 * @property string|null $logo_path
 * @property string|null $favicon_path
 * @property string|null $facebook_url
 * @property string|null $twitter_url
 * @property string|null $instagram_url
 * @property string|null $linkedin_url
 * @property string|null $youtube_url
 * @property string|null $working_hours
 */
class SiteSetting extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * Grouped logically for readability.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        // Basic Info
        'site_name',
        'description',
        'email',
        'phone',
        'address',
        'working_hours',

        // Additional Contact
        'customer_care_phone',
        'hotline_number',
        'whatsapp_number',

        // Media
        'logo_path',
        'favicon_path',

        // Social Links
        'facebook_url',
        'twitter_url',
        'instagram_url',
        'youtube_url',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'working_hours' => 'string',
    ];
}
