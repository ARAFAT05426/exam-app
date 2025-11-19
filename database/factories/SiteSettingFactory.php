<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SiteSettingFactory extends Factory
{
    public function definition(): array
    {
        $rgb = fn() => implode(' ', $this->faker->rgbColorAsArray);

        return [
            // Basic Site Information
            'site_name' => $this->faker->company,
            'site_title' => $this->faker->catchPhrase,
            'description' => $this->faker->sentence(10),

            // Contact Information
            'email' => $this->faker->companyEmail,
            'support_email' => $this->faker->companyEmail,
            'phone' => $this->faker->numerify('##########'),
            'customer_care_phone' => $this->faker->numerify('##########'),
            'hotline_number' => $this->faker->numerify('##########'),
            'whatsapp_number' => $this->faker->numerify('##########'),
            'toll_free_number' => '1-800-' . $this->faker->numerify('###-####'),
            'fax_number' => $this->faker->numerify('##########'),
            'address' => $this->faker->address,

            // Media Assets
            'logo_path' => 'logos/dummy-logo.png',
            'favicon_path' => 'logos/dummy-favicon.ico',
            'watermark_path' => 'images/dummy-watermark.png',
            'placeholder_image_path' => 'images/dummy-placeholder.jpg',

            // Social Media Links
            'facebook_url' => 'https://facebook.com/' . $this->faker->userName,
            'twitter_url' => 'https://twitter.com/' . $this->faker->userName,
            'instagram_url' => 'https://instagram.com/' . $this->faker->userName,
            'youtube_url' => 'https://youtube.com/' . $this->faker->userName,
            'linkedin_url' => 'https://linkedin.com/company/' . $this->faker->company,
            'pinterest_url' => 'https://pinterest.com/' . $this->faker->userName,
            'tiktok_url' => 'https://tiktok.com/@' . $this->faker->userName,
            'snapchat_url' => 'https://snapchat.com/add/' . $this->faker->userName,
            'reddit_url' => 'https://reddit.com/r/' . $this->faker->word,
            'discord_url' => 'https://discord.gg/' . $this->faker->bothify('??????'),
            'github_url' => 'https://github.com/' . $this->faker->userName,
            'medium_url' => 'https://medium.com/@' . $this->faker->userName,
            'quora_url' => 'https://quora.com/profile/' . $this->faker->userName,

            // Map
            'google_maps_embed_url' => 'https://www.google.com/maps/embed?pb=' . $this->faker->bothify('??????'),

            // Business Information
            'working_hours' => "Mon-Fri: 9am-5pm\nSat: 10am-2pm\nSun: Closed",
            'currency' => $this->faker->randomElement(['USD', 'EUR', 'GBP', 'JPY', 'CAD', 'AUD']),
            'currency_symbol' => fn($attributes) => [
                'USD' => '$',
                'EUR' => '€',
                'GBP' => '£',
                'JPY' => '¥',
                'CAD' => 'C$',
                'AUD' => 'A$'
            ][$attributes['currency']] ?? '$',
            'pagination_limit' => $this->faker->numberBetween(10, 50),

            // SEO
            'custom_head_scripts' => '<script>console.log("head");</script>',
            'custom_body_scripts' => '<script>console.log("body");</script>',
            'custom_footer_scripts' => '<script>console.log("footer");</script>',
            'schema_markup' => json_encode([
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => $this->faker->company,
                'url' => $this->faker->url,
            ]),
            'robots_txt_content' => "User-agent: *\nAllow: /\nSitemap: " . $this->faker->url . "/sitemap.xml",

            // Brand Colors (matching migration exactly)
            'primary' => $rgb(),
            'primary_dark' => $rgb(),
            'secondary' => $rgb(),
            'secondary_dark' => $rgb(),
            'accent' => $rgb(),
            'accent_dark' => $rgb(),

            // Background Colors
            'bg_primary' => $rgb(),
            'bg_secondary' => $rgb(),
            'bg_primary_dark' => $rgb(),
            'bg_secondary_dark' => $rgb(),
            'bg_overlay' => $rgb(),
            'bg_card' => $rgb(),
            'bg_card_dark' => $rgb(),
            'bg_hover' => $rgb(),
            'bg_hover_dark' => $rgb(),

            // Text Colors
            'text_primary' => $rgb(),
            'text_secondary' => $rgb(),
            'text_primary_dark' => $rgb(),
            'text_secondary_dark' => $rgb(),
            'text_disabled' => $rgb(),

            // Border Colors
            'border_primary' => $rgb(),
            'border_secondary' => $rgb(),
            'border_primary_dark' => $rgb(),
            'border_secondary_dark' => $rgb(),

            // Security
            'max_upload_size' => $this->faker->numberBetween(5120, 20480),

            // Additional Information
            'footer_text' => '© ' . date('Y') . ' ' . $this->faker->company,
            'custom_css' => '.custom{}',
            'custom_js' => 'console.log("custom");',

            // Metadata
            'version' => $this->faker->semver,
            'admin_notes' => $this->faker->sentence(10),
        ];
    }
}
