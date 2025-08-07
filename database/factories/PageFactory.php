<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PagesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'name' => 'Home',
                'slug' => '/',
            ],
            [
                'name' => 'Products',
                'slug' => 'products',
            ],
            [
                'name' => 'FAQs',
                'slug' => 'faqs',
            ],
        ];

        foreach ($pages as $data) {
            $name = $data['name'];

            Page::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'name' => $name,
                    'meta_title' => $name . ' | ' . config('app.name'),
                    'meta_description' => fake()->sentence(15),
                    'meta_keywords' => implode(', ', fake()->words(6)),
                    'canonical_url' => null,
                    'og_title' => $name,
                    'og_description' => fake()->sentence(12),
                    'og_image' => fake()->imageUrl(1200, 630, 'business', true, 'SEO'),
                ]
            );
        }
    }
}
