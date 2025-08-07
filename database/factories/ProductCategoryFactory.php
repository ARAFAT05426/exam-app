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
            'parent_id' => null, // Can be assigned later to create nested categories
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
            'image' => 'https://organis.themeposh.net/public/media/01072022121100-600x600-coffee-and-tea.png',
            'description' => $this->faker->paragraph,
            'meta_title' => ucfirst($name) . ' | ' . config('app.name'),
            'meta_description' => $this->faker->sentence(12),
            'meta_keywords' => implode(', ', $this->faker->words(5)),
            'status' => $this->faker->randomElement(['active']),
        ];
    }
}
