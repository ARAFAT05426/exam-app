<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class SiteSettingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'site_name' => $this->faker->company,
            'description' => $this->faker->sentence(5),
            'email' => $this->faker->companyEmail,
            'phone' => $this->faker->numerify('##########'), // Simple 10-digit number
            'customer_care_phone' => $this->faker->numerify('##########'),
            'hotline_number' => $this->faker->numerify('##########'),
            'whatsapp_number' => $this->faker->numerify('##########'),
            'address' => $this->faker->address,
            'logo_path' => 'logos/dummy-logo.png',
            'favicon_path' => 'logos/dummy-favicon.ico',
            'facebook_url' => 'https://facebook.com/dummy',
            'twitter_url' => 'https://twitter.com/dummy',
            'instagram_url' => 'https://instagram.com/dummy',
            'youtube_url' => 'https://youtube.com/dummy',
            'working_hours' => "Monday-Friday: 9AM-5PM\nSaturday: 10AM-2PM\nSunday: Closed",
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
