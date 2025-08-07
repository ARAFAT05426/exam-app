<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductBrand>
 */
class ProductBrandFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->unique()->company;

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'logo' => 'https://placehold.co/600x400?text=Product+Image',
            'website' => $this->faker->url(),
            'description' => $this->faker->sentence(),
            'sort_order' => $this->faker->numberBetween(0, 10),
            'meta_title' => $this->faker->sentence(3),
            'meta_description' => $this->faker->sentence(10),
            'status' => 'active',
        ];
    }
}
