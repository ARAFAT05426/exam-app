<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Faq>
 */
class FaqFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'question'   => $this->faker->sentence(8),  // A question-like sentence
            'answer'     => $this->faker->paragraph(3), // A multi-sentence answer
            'sort_order' => $this->faker->numberBetween(0, 100), // Random sort order
            'status'     => $this->faker->randomElement(['active', 'inactive']),
        ];
    }
}
