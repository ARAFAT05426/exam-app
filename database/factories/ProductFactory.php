<?php

namespace Database\Factories;

use App\Models\ProductBrand;
use App\Models\ProductCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name    = $this->faker->unique()->words(3, true);
        $slug    = Str::slug($name);
        $sku     = strtoupper(Str::random(8));
        $price   = $this->faker->randomFloat(2, 10, 500);
        $type    = $this->faker->randomElement(['flat', 'percent']);
        $discount = $type === 'percent'
            ? $this->faker->randomFloat(2, 0, 100)
            : $this->faker->randomFloat(2, 0, $price - 1);

        return [
            'product_category_id' => ProductCategory::inRandomOrder()->first()?->id ?? ProductCategory::factory(),
            'product_brand_id' => ProductBrand::inRandomOrder()->first()?->id ?? ProductBrand::factory(),
            'name'                => $name,
            'slug'                => $slug,
            'sku'                 => $sku,
            'short_description'   => $this->faker->sentence,
            'description'         => $this->faker->paragraph,
            'price'               => $price,
            'discount'            => $discount,
            'discount_type'       => $type,
            'stock'               => $this->faker->numberBetween(0, 100),
            'image'               => 'https://placehold.co/600x400?text=Product+Image',
            'gallery_images'      => [
                'https://placehold.co/600x400?text=Gallery+1',
                'https://placehold.co/600x400?text=Gallery+2',
                'https://placehold.co/600x400?text=Gallery+3',
            ],
            'status'              => $this->faker->randomElement(['active', 'draft', 'out_of_stock']),
            'highlight'           => $this->faker->randomElement(['featured', 'new', 'bestseller']),
            'views'               => $this->faker->numberBetween(0, 1000),
            'sales'               => $this->faker->numberBetween(0, 500),
            'weight'              => $this->faker->randomFloat(2, 0.1, 10),
            'length'              => $this->faker->randomFloat(2, 1, 100),
            'width'               => $this->faker->randomFloat(2, 1, 100),
            'height'              => $this->faker->randomFloat(2, 1, 100),
            'attributes'          => [
                'color' => $this->faker->safeColorName(),
                'size'  => $this->faker->randomElement(['S', 'M', 'L', 'XL']),
            ],
            'options'             => [
                'warranty' => '1 year',
                'returnable' => true,
            ],
            'variations'          => [
                ['sku' => strtoupper(Str::random(6)), 'price' => $price + 10],
                ['sku' => strtoupper(Str::random(6)), 'price' => $price + 20],
            ],
            'meta_title'          => $this->faker->sentence(6),
            'meta_description'    => $this->faker->paragraph,
            'meta_keywords'       => implode(', ', $this->faker->words(6)),
        ];
    }
}
