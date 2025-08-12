<?php

namespace Database\Factories;

use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductCategoryFactory extends Factory
{
    protected $model = ProductCategory::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->words(2, true);

        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
            'image' => 'https://dhwlmfdjv7qwl.cloudfront.net/xqATma8x1jC9LFrRPfIN5.jpg',
            'description' => $this->faker->paragraph,
            'meta_title' => ucfirst($name) . ' | ' . config('app.name'),
            'meta_description' => $this->faker->sentence(12),
            'meta_keywords' => implode(', ', $this->faker->words(5)),
            'status' => $this->faker->randomElement(['active']),
        ];
    }
}
