<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Page;

class PageFactory extends Factory
{
    protected $model = Page::class;

    public function definition(): array
    {
        $name = $this->faker->unique()->words(2, true); // e.g., "About Us"
        $slug = Str::slug($name); // "about-us"

        return [
            'name' => $name,
            'slug' => $slug,
            'content' => $this->faker->paragraphs(rand(3, 6), true),
            // SEO: Core
            'meta_title' => $this->faker->sentence(6, true),
            'meta_description' => $this->faker->text(160),
            'meta_keywords' => implode(',', $this->faker->words(5)),
            'canonical_url' => $this->faker->url(),
            'meta_robots' => $this->faker->randomElement(['index,follow', 'noindex,nofollow']),

            // SEO: Open Graph
            'og_type' => $this->faker->randomElement(['website', 'article']),
            'og_title' => $this->faker->sentence(6),
            'og_description' => $this->faker->text(100),
            'og_image' => $this->faker->imageUrl(1200, 630, 'business', true),

            // SEO: Twitter
            'twitter_card' => $this->faker->randomElement(['summary', 'summary_large_image']),
            'twitter_title' => $this->faker->sentence(6),
            'twitter_description' => $this->faker->text(100),
            'twitter_image' => $this->faker->imageUrl(1200, 630, 'business', true),

            // Scripts / Tracking
            'head_scripts' => '<script>// Custom head script</script>',
            'body_scripts' => '<script>// Custom body script</script>',

            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
