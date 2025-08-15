<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PagesSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            '/' => [
                'name' => 'Homepage',
                'content' => <<<HTML
                    <h1>Welcome to Our Website</h1>
                    <p>We are delighted to have you here! Explore our products, services, and exciting offers. Our goal is to provide top-quality solutions tailored to your needs.</p>
                    <p>Start your journey with us today and experience the difference.</p>
                HTML,
            ],

            'About Us' => [
                'name' => 'About Us',
                'content' => <<<HTML
                    <h1>About Us</h1>
                    <p>Welcome to our company! We are committed to providing the best services to our customers. Our mission is to deliver quality and value with every interaction.</p>
                    <p>Founded in 2020, we have quickly grown to become a trusted name in the industry.</p>
                HTML,
            ],

            'Privacy Policy' => [
                'name' => 'Privacy Policy',
                'content' => <<<HTML
                    <h1>Privacy Policy</h1>
                    <p>Your privacy is important to us. We collect and use your data solely to improve your experience and to provide our services effectively.</p>
                    <p>We do not share your personal information with third parties without your consent, except as required by law.</p>
                HTML,
            ],

            'Refund And Return' => [
                'name' => 'Refund And Return',
                'content' => <<<HTML
                    <h1>Refund and Return Policy</h1>
                    <p>If you are not satisfied with your purchase, you may return it within 30 days for a full refund.</p>
                    <p>Please ensure the product is unused and in its original packaging. Contact our support team to initiate a return.</p>
                HTML,
            ],

            'Terms and Conditions' => [
                'name' => 'Terms and Conditions',
                'content' => <<<HTML
                    <h1>Terms and Conditions</h1>
                    <p>By using our services, you agree to comply with our terms and conditions.</p>
                    <p>Please read these terms carefully before using our website.</p>
                HTML,
            ],
        ];

        foreach ($pages as $slugKey => $page) {
            // Use the provided slug if it's "/", otherwise generate it
            $slug = $slugKey === '/' ? '/' : Str::slug($page['name']);

            Page::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $page['name'],
                    'slug' => $slug,
                    'content' => $page['content'],

                    // SEO: Core
                    'meta_title' => "{$page['name']} | " . config('app.name'),
                    'meta_description' => fake()->sentence(15),
                    'meta_keywords' => implode(', ', fake()->words(6)),
                    'canonical_url' => null,
                    'meta_robots' => 'index,follow',

                    // SEO: Open Graph
                    'og_type' => 'website',
                    'og_title' => $page['name'],
                    'og_description' => fake()->sentence(12),
                    'og_image' => fake()->imageUrl(1200, 630, 'business', true, 'SEO'),

                    // SEO: Twitter
                    'twitter_card' => 'summary_large_image',
                    'twitter_title' => $page['name'],
                    'twitter_description' => fake()->sentence(12),
                    'twitter_image' => fake()->imageUrl(800, 418, 'business', true, 'Twitter'),

                    // Scripts
                    'head_scripts' => '<script></script>',
                    'body_scripts' => '<script></script>',
                ]
            );
        }
    }
}
