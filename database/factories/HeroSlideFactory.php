<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'heading' => $this->faker->sentence(3),
            'sub_heading' => $this->faker->sentence(4),
            'description' => $this->faker->paragraph(3),
            'bg_image' => 'https://placehold.co/1600x820?text=' . urlencode($this->faker->words(2, true)),
            'button_text' => $this->faker->randomElement(['Learn More', 'Get Started', 'Contact Us']),
            'link' => $this->faker->optional(0.7)->url(),
            'status' => $this->faker->randomElement(['active', 'inactive', 'draft']),
            'sort_order' => $this->faker->numberBetween(0, 100)
        ];
    }
}
