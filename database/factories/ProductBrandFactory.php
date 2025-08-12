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
        $brandSeries = [
            ['Series Alpha', 'Series Beta'],
            ['Series Gamma', 'Series Delta', 'Series Omega'],
            ['Series Sigma', 'Series Theta'],
            ['Series Zeta', 'Series Epsilon', 'Series Lambda'],
            ['Series Alpha', 'Series Omega', 'Series Sigma'],
            // add as many fixed arrays as you want
        ];

        $name = $this->faker->unique()->company;

        // Pick one fixed series array for this brand (rotating or random)
        static $index = 0;
        $series = $brandSeries[$index % count($brandSeries)];
        $index++;

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'logo' => 'https://placehold.co/600x400?text=Product+Image',
            'series' => json_encode($series),
            'website' => $this->faker->url(),
            'description' => $this->faker->sentence(),
            'sort_order' => $this->faker->numberBetween(0, 10),
            'meta_title' => $this->faker->sentence(3),
            'meta_description' => $this->faker->sentence(10),
            'status' => 'active',
        ];
    }
}
