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
        $packageName = $this->faker->unique()->words(2, true); // e.g., "Starter Pack"
        $status = $this->faker->randomElement(['active', 'draft']);

        return [
            // Relationship
            'category_id' => Category::inRandomOrder()->first()->id,

            // Basic Information
            'name' => $packageName,
            'slug' => Str::slug($packageName),
            'description' => $this->faker->paragraph(3),
            'features' => $this->faker->sentences(4), // Generates an array of sentences

            // Pricing
            'price' => $this->faker->randomFloat(2, 9.99, 299.99),
            'billing_interval' => $this->faker->randomElement(['one_time', 'monthly', 'yearly']),

            // Sorting & Status
            'order' => $this->faker->unique()->numberBetween(1, 100),
            'status' => $status,
        ];
    }
}
