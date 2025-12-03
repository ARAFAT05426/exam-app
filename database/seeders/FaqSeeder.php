<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Faq;
use Illuminate\Support\Facades\DB;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Clear existing FAQs to start fresh
        DB::table('faqs')->delete();

        $faqs = [
            // --- General & Content ---
            [
                'question' => 'What subjects and grade levels do you cover?',
                'answer' => 'We currently focus on Mathematics for elementary school students, specifically Class 1 through Class 5. Our packages are designed by educators to align with common core and standard school curriculums. We are always working to expand our offerings to other subjects and grade levels.',
                'sort_order' => 1,
                'status' => 'active',
            ],
            [
                'question' => 'How are the learning packages structured?',
                'answer' => 'Each package is centered around a specific topic, like "Multiplication Basics" for Class 3. A package includes a series of questions that progress in difficulty, from basic concepts to more complex word problems. Each question provides instant feedback, a step-by-step explanation, and hints to guide the learning process.',
                'sort_order' => 2,
                'status' => 'active',
            ],
            [
                'question' => 'Is there a time limit for completing a package?',
                'answer' => 'The duration listed on a package (e.g., 30 minutes) is an estimated time for completion and can be used for timed practice sessions to simulate an exam environment. However, you have unlimited access to the package itself and can learn at your own pace without any pressure.',
                'sort_order' => 3,
                'status' => 'active',
            ],
            [
                'question' => 'Can I try a package before I buy it?',
                'answer' => 'Yes! We offer a selection of free sample questions for each package. This allows you and your child to experience our teaching style and interface before making a purchase. Look for the "Try Free Sample" button on the package details page.',
                'sort_order' => 4,
                'status' => 'active',
            ],

            // --- Account & Billing ---
            [
                'question' => 'How does the pricing work? Is it a subscription?',
                'answer' => 'Our packages are based on a one-time purchase model. This means you pay once and get lifetime access to the content you bought. There are no recurring monthly or annual subscription fees, giving you flexibility and control over your spending.',
                'sort_order' => 5,
                'status' => 'active',
            ],
            [
                'question' => 'What payment methods do you accept?',
                'answer' => 'We accept all major credit cards (Visa, MasterCard, American Express), as well as PayPal. All payment transactions are secured with SSL encryption to ensure your information is safe.',
                'sort_order' => 6,
                'status' => 'active',
            ],
            [
                'question' => 'Can I get a refund if I\'m not satisfied?',
                'answer' => 'We offer a 14-day money-back guarantee. If you are not completely satisfied with your purchase, please contact our support team within 14 days of the transaction, and we will issue a full refund, no questions asked.',
                'sort_order' => 7,
                'status' => 'active',
            ],

            // --- Technical & Troubleshooting ---
            [
                'question' => 'Can I access the content on multiple devices?',
                'answer' => 'Absolutely! Your account can be logged in on a tablet, computer, or smartphone. Your child\'s progress is synced across all devices as long as you are logged into your account, allowing for seamless learning anywhere, anytime.',
                'sort_order' => 8,
                'status' => 'active',
            ],
            [
                'question' => 'What are the technical requirements?',
                'answer' => 'Our platform is web-based and works on any modern web browser, including the latest versions of Chrome, Firefox, Safari, and Edge. A stable internet connection is required. We do not require any software downloads or installations.',
                'sort_order' => 9,
                'status' => 'active',
            ],
            [
                'question' => 'How do I reset my password?',
                'answer' => 'If you\'ve forgotten your password, please click on the "Forgot Password?" link on the login page. Enter your registered email address, and we will send you instructions on how to create a new password. If you don\'t receive the email, please check your spam folder.',
                'sort_order' => 10,
                'status' => 'active',
            ],
            [
                'question' => 'How can I track my child\'s progress?',
                'answer' => 'Our Parent Dashboard provides a comprehensive overview of your child\'s activity. You can see which packages they have completed, view their scores on individual questions, and identify areas where they may need more practice. This helps you stay informed and involved in their learning journey.',
                'sort_order' => 11,
                'status' => 'active',
            ],
        ];

        foreach ($faqs as $faq) {
            Faq::create($faq);
        }
    }
}
