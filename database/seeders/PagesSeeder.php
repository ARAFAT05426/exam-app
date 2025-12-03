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

            // Homepage
            '/' => [
                'name' => 'Homepage',
                'content' => <<<HTML
                    <h1>Welcome to Our Website</h1>
                    <p>We are delighted to have you here! Explore our products, services, and exciting offers. Our goal is to provide top-quality solutions tailored to your needs.</p>
                    <p>Start your journey with us today and experience the difference.</p>
                HTML,
                'secondary_content' => <<<HTML
                    <h2>Why Choose Us?</h2>
                    <p>We focus on quality, trust, customer satisfaction, and innovation.</p>
                HTML,
            ],

            // About Us
            'about-us' => [
                'name' => 'About Us',
                'content' => <<<HTML
                    <h1>About Us</h1>
                    <p>Welcome to our company! We are committed to providing the best services to our customers. Our mission is to deliver quality and value with every interaction.</p>
                    <p>Founded in 2020, we have quickly grown to become a trusted name in the industry.</p>
                HTML,
                'secondary_content' => <<<HTML
                    <h2>Our Values</h2>
                    <p>Integrity, Excellence, and Customer-first Approach.</p>
                HTML,
            ],

            // FAQs
            'faqs' => [
                'name' => 'FAQs',
                'content' => <<<HTML
                    <h1>Frequently Asked Questions</h1>
                    <p>Here you will find answers to the questions we get asked the most.</p>
                HTML,
                'secondary_content' => <<<HTML
                    <h2>More Help</h2>
                    <p>If you still have questions, contact our support team.</p>
                HTML,
            ],

            // Contact
            'contact' => [
                'name' => 'Contact Us',
                'content' => <<<HTML
                    <h1>Contact Us</h1>
                    <p>If you have any questions, feel free to reach out using the form on this page.</p>
                HTML,
                'secondary_content' => <<<HTML
                    <h2>Support Hours</h2>
                    <p>We are available from 9 AM to 6 PM (Mon–Fri).</p>
                HTML,
            ],

            // Blogs page info
            'blogs' => [
                'name' => 'Blogs',
                'content' => <<<HTML
                    <h1>Our Latest Blogs</h1>
                    <p>Explore helpful articles, news, and updates.</p>
                HTML,
                'secondary_content' => <<<HTML
                    <h2>Stay Updated</h2>
                    <p>We publish new articles regularly — check back often!</p>
                HTML,
            ],

            // Privacy Policy
            'privacy-policy' => [
                'name' => 'Privacy Policy',
                'content' => <<<HTML
                    <h1>Privacy Policy</h1>
                    <p>Your privacy is important to us. We collect and use your data solely to improve your experience.</p>
                    <p>We never share your personal information without your consent unless required by law.</p>
                HTML,
                'secondary_content' => <<<HTML
                    <h2>Data Security</h2>
                    <p>We use industry-grade security systems to protect your information.</p>
                HTML,
            ],

            // Terms & Conditions
            'terms-and-conditions' => [
                'name' => 'Terms and Conditions',
                'content' => <<<HTML
                    <h1>Terms and Conditions</h1>
                    <p>By using our services, you agree to comply with our terms.</p>
                    <p>Please read everything carefully.</p>
                HTML,
                'secondary_content' => <<<HTML
                    <h2>Usage Policy</h2>
                    <p>Misuse of our services may result in account restrictions.</p>
                HTML,
            ],

            // Refund & Return
            'refund-and-return' => [
                'name' => 'Refund and Return Policy',
                'content' => <<<HTML
                    <h1>Refund & Return Policy</h1>
                    <p>We offer easy and fast refund & return options to keep your experience smooth.</p>
                    <p>If you're not satisfied, you may request a return or refund following our guidelines.</p>
                HTML,
                'secondary_content' => <<<HTML
                    <h2>Return Conditions</h2>
                    <p>Items must be unused and returned within 7 days of delivery.</p>
                HTML,
            ],
        ];

        foreach ($pages as $slugKey => $page) {

            $slug = $slugKey === '/' ? '/' : Str::slug($slugKey);

            Page::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $page['name'],
                    'slug' => $slug,
                    'protected' => true,
                    'content' => $page['content'],
                    'secondary_content' => $page['secondary_content'] ?? null,

                    'meta_title' => null,
                    'meta_description' => null,
                    'meta_keywords' => null,
                    'canonical_url' => null,
                    'meta_robots' => 'index,follow',

                    'og_type' => 'website',
                    'og_title' => null,
                    'og_description' => null,
                    'og_image' => null,

                    'twitter_card' => 'summary_large_image',
                    'twitter_title' => null,
                    'twitter_description' => null,
                    'twitter_image' => null,

                    'head_scripts' => null,
                    'body_scripts' => null,
                ]
            );
        }
    }
}
