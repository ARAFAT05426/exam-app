<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Banner>
 */
class BannerFactory extends Factory
{
    public function definition(): array
    {
        $bannerTypes = [
            'main_banner',
            'side_banner_1',
            'side_banner_2',
            'promotion',
            'announcement',
            'event',
            'collection'
        ];

        return [
            'type'        => $this->faker->randomElement($bannerTypes),
            'heading'     => $this->faker->sentence(3),
            'sub_heading' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(3),
            'bg_image'    => 'https://placehold.co/1920x600?text=' . urlencode($this->faker->words(2, true)),
            'button_text' => $this->faker->randomElement(['Learn More', 'Shop Now', 'Contact Us', 'View Collection', 'Register Now', null]),
            'link'        => $this->faker->optional(0.7)->url(),
            'status'      => $this->faker->randomElement(['active', 'draft', 'active', 'active', 'active']), // 80% chance of active
            'sort_order'  => $this->faker->numberBetween(0, 100),
            'start_date'  => $this->faker->optional(0.8)->dateTimeBetween('-1 month', '+1 month'), // 80% chance of having a start date
            'end_date'    => $this->faker->optional(0.6)->dateTimeBetween('+1 day', '+2 months'), // 60% chance of having an end date
        ];
    }

    // Optionally add state methods for specific banner types
    public function mainBanner(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'type' => 'main_banner',
                'sort_order' => $this->faker->numberBetween(0, 10), // Main banners typically have higher priority
            ];
        });
    }

    public function active(): Factory
    {
        return $this->state(function (array $attributes) {
            return [
                'status' => 'active',
            ];
        });
    }
}
