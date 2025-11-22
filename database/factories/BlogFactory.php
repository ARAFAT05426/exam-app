<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str; // Import the Str class

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Blog>
 */
class BlogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(6, true); // Generate a title to reuse
        $content = $this->faker->paragraphs(15, true); // Generate content to reuse

        return [
            'title' => $title,
            'slug' => Str::slug($title), // Create a URL-friendly slug from the title
            'excerpt' => $this->faker->text(200),
            'content' => $content,
            'featured_image' => $this->faker->imageUrl(1200, 630, 'blogs', true),
            'gallery' => $this->faker->boolean(70) ? [ // 70% chance of having a gallery
                $this->faker->imageUrl(800, 600, 'blogs', true),
                $this->faker->imageUrl(800, 600, 'blogs', true),
                $this->faker->imageUrl(800, 600, 'blogs', true),
            ] : null,
            'view_count' => $this->faker->numberBetween(0, 10000),
            'read_time' => $this->faker->numberBetween(2, 15), // in minutes
            'status' => $this->faker->randomElement(['active', 'draft']),

            // SEO Fields
            'meta_title' => $title, // Often the same as the main title
            'meta_description' => $this->faker->text(160),
            'meta_keywords' => implode(', ', $this->faker->words(5)),
            'canonical_url' => $this->faker->url(),
            'meta_robots' => $this->faker->randomElement(['index,follow', 'noindex,nofollow']),
            'og_type' => 'article', // More specific than 'website' for a blog post
            'og_title' => $title,
            'og_description' => $this->faker->text(160),
            'og_image' => $this->faker->imageUrl(1200, 630, 'blogs', true),
            'twitter_card' => 'summary_large_image',
            'twitter_title' => $title,
            'twitter_description' => $this->faker->text(160),
            'twitter_image' => $this->faker->imageUrl(1200, 600, 'blogs', true),
        ];
    }
}
