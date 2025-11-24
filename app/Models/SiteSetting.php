<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        // Basic Site Information
        'site_name',
        'site_title',
        'description',

        // Contact Information
        'email',
        'support_email',
        'phone',
        'customer_care_phone',
        'hotline_number',
        'whatsapp_number',
        'toll_free_number',
        'fax_number',
        'address',

        // Media Assets
        'logo_path',
        'favicon_path',
        'watermark_path',
        'placeholder_image_path',

        // Social Media Links
        'facebook_url',
        'twitter_url',
        'instagram_url',
        'youtube_url',
        'linkedin_url',
        'pinterest_url',
        'tiktok_url',
        'snapchat_url',
        'reddit_url',
        'discord_url',
        'github_url',
        'medium_url',
        'quora_url',

        // Map & Location
        'google_maps_embed_url',

        // Business Information
        'working_hours',
        'currency',
        'currency_symbol',
        'pagination_limit',

        // SEO & Analytics
        'custom_head_scripts',
        'custom_body_scripts',
        'custom_footer_scripts',
        'schema_markup',
        'robots_txt_content',

        // Brand Colors
        'primary',
        'primary_dark',
        'primary_hover',
        'secondary',
        'secondary_dark',
        'secondary_hover',
        'accent',
        'accent_dark',
        'accent_hover',
        'neutral',
        'neutral_dark',
        'neutral_hover',
        'card',
        'card_dark',
        'card_hover',

        // Background Colors
        'background',
        'surface',
        'surface_alt',
        'overlay',

        // Text Colors
        'text_primary',
        'text_primary_dark',
        'text_secondary',
        'text_secondary_dark',

        // Border Colors
        'border',
        'border_dark',
        'border_hover',

        // Security & Performance
        'max_upload_size',

        // Additional Information
        'footer_text',
        'custom_css',
        'custom_js',

        // Metadata
        'version',
        'admin_notes',
    ];

    protected $casts = [
        'schema_markup' => 'json',
        'pagination_limit' => 'integer',
        'max_upload_size' => 'integer',
        'working_hours' => 'string',
        'custom_head_scripts' => 'string',
        'custom_body_scripts' => 'string',
        'custom_footer_scripts' => 'string',
        'footer_text' => 'string',
        'custom_css' => 'string',
        'custom_js' => 'string',
        'admin_notes' => 'string',
        'description' => 'string',
        'address' => 'string',
        'google_maps_embed_url' => 'string',
        'robots_txt_content' => 'string',
    ];
}
