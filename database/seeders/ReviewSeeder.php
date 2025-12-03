<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Review;
use Illuminate\Support\Facades\DB;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Clear existing reviews to start fresh
        DB::table('reviews')->delete();

        $reviews = [
            // --- Approved Reviews ---
            [
                'first_name' => 'Alice',
                'last_name' => 'Johnson',
                'email' => 'alice.j@example.com',
                'rating' => 5,
                'comment' => 'The Class 3 multiplication package was a game-changer for us! My son was struggling with his times tables, but the practice questions and clear explanations helped him improve so much. He actually enjoys math now. The word problems were especially helpful in applying the concepts. Highly recommend!',
                'status' => 'approved',
                'ip_address' => '192.168.1.10',
                'created_at' => now()->subDays(15),
            ],
            [
                'first_name' => 'Bob',
                'last_name' => 'Smith',
                'email' => 'b.smith@example.com',
                'rating' => 4,
                'comment' => 'Great content and the variety of questions keeps my daughter engaged. The platform is easy to navigate. The only reason I\'m not giving 5 stars is that I wish there were more challenging "bonus" questions at the end for kids who master the content quickly. Overall, a very valuable resource.',
                'status' => 'approved',
                'ip_address' => '192.168.1.11',
                'created_at' => now()->subDays(12),
            ],
            [
                'first_name' => 'Charlie',
                'last_name' => 'Brown',
                'email' => 'charlie.b@example.com',
                'rating' => 5,
                'comment' => 'Excellent value for money. As a homeschooling parent, I\'m always looking for high-quality, affordable resources. This package is perfect. The instructions are clear, and the progress tracking is a fantastic feature to see where she needs more help. We will definitely be purchasing the next level.',
                'status' => 'approved',
                'ip_address' => '10.0.0.5',
                'created_at' => now()->subDays(10),
            ],
            [
                'first_name' => 'Diana',
                'last_name' => 'Prince',
                'email' => 'diana.p@example.com',
                'rating' => 3,
                'comment' => 'It\'s an okay product. The questions are good, but I found some of the explanations a bit too advanced for a third-grader to understand on their own. I had to sit with him and re-explain things. It\'s good for practice, but not as much for learning new concepts independently.',
                'status' => 'approved',
                'ip_address' => '172.16.0.8',
                'created_at' => now()->subDays(8),
            ],
            [
                'first_name' => 'Frank',
                'last_name' => 'Miller',
                'email' => 'frank.miller@example.com',
                'rating' => 5,
                'comment' => 'I was skeptical at first, but this platform really works. My child\'s confidence in math has soared. The timed practice sessions helped her prepare for her school tests, and her scores have improved dramatically. Thank you for creating such a wonderful tool!',
                'status' => 'approved',
                'ip_address' => '192.168.1.15',
                'created_at' => now()->subDays(6),
            ],
            [
                'first_name' => 'Grace',
                'last_name' => 'Hopper',
                'email' => 'grace.h@example.com',
                'rating' => 4,
                'comment' => 'The content is solid and aligns well with the school curriculum. My only issue was a minor bug on the mobile site where the answer box would sometimes disappear. I reported it and it was fixed within a day. Amazing customer support!',
                'status' => 'approved',
                'ip_address' => '127.0.0.1',
                'created_at' => now()->subDays(4),
            ],
            [
                'first_name' => 'Henry',
                'last_name' => 'Ford',
                'email' => 'h.ford@example.com',
                'rating' => 5,
                'comment' => 'Simple, effective, and to the point. No distracting animations or games, just pure math practice. This is exactly what I wanted to supplement my child\'s learning. The one-time purchase model is a huge plus.',
                'status' => 'approved',
                'ip_address' => '192.168.1.20',
                'created_at' => now()->subDays(2),
            ],

            // --- Pending Reviews (awaiting moderation) ---
            [
                'first_name' => 'Ivy',
                'last_name' => 'Jones',
                'email' => 'ivy.jones@example.com',
                'rating' => 5,
                'comment' => 'This is the best math help website!!! My kid loves it.',
                'status' => 'approved',
                'ip_address' => '10.0.0.12',
                'created_at' => now()->subHours(18),
            ],
            [
                'first_name' => 'Jack',
                'last_name' => 'Williams',
                'email' => 'j.williams@example.com',
                'rating' => 2,
                'comment' => 'I paid for the package but it didn\'t help at all. My child still finds division hard. I want a refund.',
                'status' => 'approved',
                'ip_address' => '172.16.0.25',
                'created_at' => now()->subHours(5),
            ],
            [
                'first_name' => 'Kate',
                'last_name' => 'Davis',
                'email' => 'kate.davis@example.com',
                'rating' => 4,
                'comment' => 'Good, but I think it would be better if there were printable worksheets for offline practice.',
                'status' => 'approved',
                'ip_address' => '192.168.2.50',
                'created_at' => now()->subHours(2),
            ],
        ];

        foreach ($reviews as $review) {
            Review::create($review);
        }
    }
}
