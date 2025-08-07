<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SiteSetting>
 */
class SiteSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'site_name' => $this->faker->company,
            'email' => $this->faker->companyEmail,
            'phone' => $this->faker->phoneNumber,
            'address' => $this->faker->address,
            'logo_path' => 'logos/NvPBB5vYq7SYUChqcxT9EXNzqMNoN85Vk2x0BZpw.png',
            'favicon_path' => 'logos/NvPBB5vYq7SYUChqcxT9EXNzqMNoN85Vk2x0BZpw.png',
            'facebook_url' => $this->faker->url,
            'twitter_url' => $this->faker->url,
            'instagram_url' => $this->faker->url,
            'linkedin_url' => $this->faker->url,
            'youtube_url' => $this->faker->url,
        ];
    }
}
