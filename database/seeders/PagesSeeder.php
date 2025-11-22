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
                    'protected' => true,
                    'content' => $page['content'],
                    'secondary_content' => null,

                    // SEO: Core (left empty as requested)
                    'meta_title' => null,
                    'meta_description' => null,
                    'meta_keywords' => null,
                    'canonical_url' => null,
                    'meta_robots' => 'index,follow',

                    // SEO: Open Graph (left empty as requested)
                    'og_type' => 'website',
                    'og_title' => null,
                    'og_description' => null,
                    'og_image' => null,

                    // SEO: Twitter (left empty as requested)
                    'twitter_card' => 'summary_large_image',
                    'twitter_title' => null,
                    'twitter_description' => null,
                    'twitter_image' => null,

                    // Scripts (left empty as requested)
                    'head_scripts' => null,
                    'body_scripts' => null,
                ]
            );
        }
    }
}
