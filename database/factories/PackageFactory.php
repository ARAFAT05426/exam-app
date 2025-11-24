<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Package>
 */
class PackageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->catchPhrase();
        $billingIntervals = ['one_time', 'monthly', 'yearly'];

        return [
            'category_id' => Category::inRandomOrder()->first()->id,
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => $this->faker->paragraph(3),
            'instructions' => $this->faker->paragraph(2),
            'features' => [
                $this->faker->words(3, true),
                $this->faker->words(4, true),
                $this->faker->words(2, true)
            ],
            'passing_score' => $this->faker->optional(0.7, null)->randomFloat(2, 60, 95),
            'duration' => $this->faker->optional(0.7, null)->numberBetween(30, 180),
            'price' => $this->faker->randomFloat(2, 0, 500),
            'billing_interval' => $this->faker->randomElement($billingIntervals),
            'order' => $this->faker->numberBetween(0, 100),
            'status' => 'active',
        ];
    }

    /**
     * Indicate that the package is active.
     */
    public function active(): static
    {
        return $this->state(fn(array $attributes) => [
            'status' => 'active',
        ]);
    }

    /**
     * Indicate that the package has a time limit.
     */
    public function withTimeLimit(): static
    {
        return $this->state(fn(array $attributes) => [
            'duration' => $this->faker->numberBetween(30, 180),
        ]);
    }

    /**
     * Indicate that the package has a passing score requirement.
     */
    public function withPassingScore(): static
    {
        return $this->state(fn(array $attributes) => [
            'passing_score' => $this->faker->randomFloat(2, 60, 95),
        ]);
    }

    /**
     * Indicate that the package is free.
     */
    public function free(): static
    {
        return $this->state(fn(array $attributes) => [
            'price' => 0.00,
        ]);
    }

    /**
     * Indicate that the package is a subscription.
     */
    public function subscription(): static
    {
        return $this->state(fn(array $attributes) => [
            'billing_interval' => $this->faker->randomElement(['monthly', 'yearly']),
        ]);
    }
}
