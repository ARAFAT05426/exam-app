<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Package;
use App\Models\Question;
use Illuminate\Support\Str;

class MathQuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create class level categories
        $categories = [
            [
                'name' => 'Class 1',
                'slug' => 'class-1',
                'description' => 'Basic math for Class 1 students (ages 6-7)',
                'order' => 1,
                'status' => 'active'
            ],
            [
                'name' => 'Class 2',
                'slug' => 'class-2',
                'description' => 'Math for Class 2 students (ages 7-8)',
                'order' => 2,
                'status' => 'active'
            ],
            [
                'name' => 'Class 3',
                'slug' => 'class-3',
                'description' => 'Math for Class 3 students (ages 8-9)',
                'order' => 3,
                'status' => 'active'
            ],
            [
                'name' => 'Class 4',
                'slug' => 'class-4',
                'description' => 'Math for Class 4 students (ages 9-10)',
                'order' => 4,
                'status' => 'active'
            ],
            [
                'name' => 'Class 5',
                'slug' => 'class-5',
                'description' => 'Math for Class 5 students (ages 10-11)',
                'order' => 5,
                'status' => 'active'
            ]
        ];

        $createdCategories = [];
        foreach ($categories as $category) {
            $createdCategories[$category['slug']] = Category::create($category);
        }

        // Create packages for each class
        $packages = [
            [
                'category_id' => $createdCategories['class-1']->id,
                'name' => 'Numbers and Counting',
                'slug' => 'class-1-numbers-counting',
                'description' => 'Learn numbers, counting, and basic addition',
                'instructions' => 'Count carefully and write your answers',
                'features' => ['10+ questions', 'Visual aids'],
                'passing_score' => 70.00,
                'duration' => 900, // 15 minutes
                'price' => 4.99,
                'billing_interval' => 'one_time',
                'order' => 1,
                'status' => 'active'
            ],
            [
                'category_id' => $createdCategories['class-2']->id,
                'name' => 'Addition and Subtraction',
                'slug' => 'class-2-addition-subtraction',
                'description' => 'Practice two-digit addition and subtraction',
                'instructions' => 'Show your work and check your answers',
                'features' => ['15+ questions', 'Step-by-step guidance'],
                'passing_score' => 70.00,
                'duration' => 1200, // 20 minutes
                'price' => 5.99,
                'billing_interval' => 'one_time',
                'order' => 1,
                'status' => 'active'
            ],
            [
                'category_id' => $createdCategories['class-3']->id,
                'name' => 'Multiplication Basics',
                'slug' => 'class-3-multiplication',
                'description' => 'Learn multiplication tables and basic division',
                'instructions' => 'Use multiplication tables to help solve problems',
                'features' => ['20+ questions', 'Times tables'],
                'passing_score' => 75.00,
                'duration' => 1500, // 25 minutes
                'price' => 6.99,
                'billing_interval' => 'one_time',
                'order' => 1,
                'status' => 'active'
            ],
            [
                'category_id' => $createdCategories['class-4']->id,
                'name' => 'Fractions and Decimals',
                'slug' => 'class-4-fractions-decimals',
                'description' => 'Introduction to fractions and decimals',
                'instructions' => 'Convert between fractions and decimals when needed',
                'features' => ['25+ questions', 'Visual fractions'],
                'passing_score' => 75.00,
                'duration' => 1800, // 30 minutes
                'price' => 7.99,
                'billing_interval' => 'one_time',
                'order' => 1,
                'status' => 'active'
            ],
            [
                'category_id' => $createdCategories['class-5']->id,
                'name' => 'Advanced Operations',
                'slug' => 'class-5-advanced-operations',
                'description' => 'Complex fractions, percentages, and geometry basics',
                'instructions' => 'Apply multiple concepts to solve problems',
                'features' => ['30+ questions', 'Problem solving'],
                'passing_score' => 80.00,
                'duration' => 2100, // 35 minutes
                'price' => 8.99,
                'billing_interval' => 'one_time',
                'order' => 1,
                'status' => 'active'
            ]
        ];

        $createdPackages = [];
        foreach ($packages as $package) {
            $createdPackages[$package['slug']] = Package::create($package);
        }

        // Create just 2 sample questions for each class (10 total)
        $this->createClass1Questions($createdPackages['class-1-numbers-counting']->id, 'class1');
        $this->createClass2Questions($createdPackages['class-2-addition-subtraction']->id, 'class2');
        $this->createClass3Questions($createdPackages['class-3-multiplication']->id, 'class3');
        $this->createClass4Questions($createdPackages['class-4-fractions-decimals']->id, 'class4');
        $this->createClass5Questions($createdPackages['class-5-advanced-operations']->id, 'class5');
    }

    /**
     * Create Class 1 math questions (ages 6-7)
     */
    private function createClass1Questions($packageId, $levelPrefix): void
    {
        $questions = [
            [
                'title' => 'Count the Objects',
                'question_text' => 'How many apples are there? 🍎🍎🍎🍎🍎',
                'type' => 'multiple_choice',
                'options' => [
                    ['value' => 'a', 'label' => '3'],
                    ['value' => 'b', 'label' => '4'],
                    ['value' => 'c', 'label' => '5'],
                    ['value' => 'd', 'label' => '6']
                ],
                'answers' => ['c'],
                'difficulty' => 'easy',
                'explanation' => 'Count each apple one by one: 1, 2, 3, 4, 5. There are 5 apples.',
                'order' => 1,
                'points' => 1,
                'estimated_time' => 30,
                'status' => 'active'
            ],
            [
                'title' => 'Simple Addition',
                'question_text' => 'What is 2 + 3?',
                'type' => 'calculation',
                'answers' => ['5'],
                'calculation' => 'Step 1: Start with 2\nStep 2: Add 3 more\nStep 3: Count: 2, 3, 4, 5\nAnswer: 5',
                'difficulty' => 'easy',
                'explanation' => 'If you have 2 items and add 3 more, you have 5 items total.',
                'order' => 2,
                'points' => 1,
                'estimated_time' => 30,
                'status' => 'active'
            ]
        ];

        foreach ($questions as $question) {
            $question['package_id'] = $packageId;
            $question['slug'] = $levelPrefix . '-' . Str::slug($question['title']);
            Question::create($question);
        }
    }

    /**
     * Create Class 2 math questions (ages 7-8)
     */
    private function createClass2Questions($packageId, $levelPrefix): void
    {
        $questions = [
            [
                'title' => 'Two-Digit Addition',
                'question_text' => 'What is 25 + 13?',
                'type' => 'multiple_choice',
                'options' => [
                    ['value' => 'a', 'label' => '36'],
                    ['value' => 'b', 'label' => '38'],
                    ['value' => 'c', 'label' => '40'],
                    ['value' => 'd', 'label' => '42']
                ],
                'answers' => ['b'],
                'difficulty' => 'easy',
                'explanation' => 'Add the ones: 5 + 3 = 8. Add the tens: 20 + 10 = 30. Then 30 + 8 = 38.',
                'order' => 1,
                'points' => 2,
                'estimated_time' => 45,
                'status' => 'active'
            ],
            [
                'title' => 'Two-Digit Subtraction',
                'question_text' => 'What is 64 - 27?',
                'type' => 'calculation',
                'answers' => ['37'],
                'calculation' => 'Step 1: Subtract ones: 4 - 7 (need to borrow)\nStep 2: Borrow 1 ten from 6 (becomes 5), add 10 to 4 (becomes 14)\nStep 3: 14 - 7 = 7\nStep 4: Subtract tens: 5 - 2 = 3\nAnswer: 37',
                'difficulty' => 'medium',
                'explanation' => 'When subtracting 27 from 64, we need to borrow from the tens place to subtract the ones place.',
                'order' => 2,
                'points' => 2,
                'estimated_time' => 60,
                'status' => 'active'
            ]
        ];

        foreach ($questions as $question) {
            $question['package_id'] = $packageId;
            $question['slug'] = $levelPrefix . '-' . Str::slug($question['title']);
            Question::create($question);
        }
    }

    /**
     * Create Class 3 math questions (ages 8-9)
     */
    private function createClass3Questions($packageId, $levelPrefix): void
    {
        $questions = [
            [
                'title' => 'Multiplication Table',
                'question_text' => 'What is 7 × 6?',
                'type' => 'multiple_choice',
                'options' => [
                    ['value' => 'a', 'label' => '40'],
                    ['value' => 'b', 'label' => '42'],
                    ['value' => 'c', 'label' => '45'],
                    ['value' => 'd', 'label' => '48']
                ],
                'answers' => ['b'],
                'difficulty' => 'easy',
                'explanation' => '7 × 6 means 7 groups of 6, or 6 added 7 times: 6 + 6 + 6 + 6 + 6 + 6 + 6 = 42.',
                'order' => 1,
                'points' => 2,
                'estimated_time' => 45,
                'status' => 'active'
            ],
            [
                'title' => 'Division Basics',
                'question_text' => 'What is 24 ÷ 4?',
                'type' => 'calculation',
                'answers' => ['6'],
                'calculation' => 'Step 1: How many groups of 4 are in 24?\nStep 2: 4 + 4 + 4 + 4 + 4 + 4 = 24\nStep 3: There are 6 groups\nAnswer: 6',
                'difficulty' => 'easy',
                'explanation' => '24 ÷ 4 asks "how many groups of 4 are in 24?" The answer is 6.',
                'order' => 2,
                'points' => 2,
                'estimated_time' => 45,
                'status' => 'active'
            ]
        ];

        foreach ($questions as $question) {
            $question['package_id'] = $packageId;
            $question['slug'] = $levelPrefix . '-' . Str::slug($question['title']);
            Question::create($question);
        }
    }

    /**
     * Create Class 4 math questions (ages 9-10)
     */
    private function createClass4Questions($packageId, $levelPrefix): void
    {
        $questions = [
            [
                'title' => 'Fraction Comparison',
                'question_text' => 'Which fraction is larger: 1/2 or 3/4?',
                'type' => 'multiple_choice',
                'options' => [
                    ['value' => 'a', 'label' => '1/2'],
                    ['value' => 'b', 'label' => '3/4'],
                    ['value' => 'c', 'label' => 'They are equal'],
                    ['value' => 'd', 'label' => 'Cannot compare']
                ],
                'answers' => ['b'],
                'difficulty' => 'medium',
                'explanation' => '1/2 = 0.5 and 3/4 = 0.75. Since 0.75 > 0.5, 3/4 is larger than 1/2.',
                'order' => 1,
                'points' => 3,
                'estimated_time' => 60,
                'status' => 'active'
            ],
            [
                'title' => 'Fraction Addition',
                'question_text' => 'What is 1/4 + 1/2?',
                'type' => 'calculation',
                'answers' => ['3/4'],
                'calculation' => 'Step 1: Find common denominator: 4\nStep 2: Convert 1/2 to 2/4\nStep 3: Add: 1/4 + 2/4 = 3/4',
                'difficulty' => 'medium',
                'explanation' => 'To add fractions with different denominators, find a common denominator first.',
                'order' => 2,
                'points' => 3,
                'estimated_time' => 75,
                'status' => 'active'
            ]
        ];

        foreach ($questions as $question) {
            $question['package_id'] = $packageId;
            $question['slug'] = $levelPrefix . '-' . Str::slug($question['title']);
            Question::create($question);
        }
    }

    /**
     * Create Class 5 math questions (ages 10-11)
     */
    private function createClass5Questions($packageId, $levelPrefix): void
    {
        $questions = [
            [
                'title' => 'Percentage Conversion',
                'question_text' => 'What is 1/4 as a percentage?',
                'type' => 'multiple_choice',
                'options' => [
                    ['value' => 'a', 'label' => '20%'],
                    ['value' => 'b', 'label' => '25%'],
                    ['value' => 'c', 'label' => '30%'],
                    ['value' => 'd', 'label' => '40%']
                ],
                'answers' => ['b'],
                'difficulty' => 'medium',
                'explanation' => '1/4 = 0.25 as a decimal. To convert to percentage, multiply by 100: 0.25 × 100 = 25%.',
                'order' => 1,
                'points' => 3,
                'estimated_time' => 60,
                'status' => 'active'
            ],
            [
                'title' => 'Area of Rectangle',
                'question_text' => 'A rectangle has a length of 8 cm and width of 5 cm. What is its area?',
                'type' => 'calculation',
                'answers' => ['40'],
                'calculation' => 'Step 1: Formula: Area = length × width\nStep 2: Substitute: Area = 8 × 5\nStep 3: Calculate: Area = 40 cm²',
                'difficulty' => 'easy',
                'explanation' => 'The area of a rectangle is calculated by multiplying its length by its width: 8 cm × 5 cm = 40 cm².',
                'order' => 2,
                'points' => 2,
                'estimated_time' => 60,
                'status' => 'active'
            ]
        ];

        foreach ($questions as $question) {
            $question['package_id'] = $packageId;
            $question['slug'] = $levelPrefix . '-' . Str::slug($question['title']);
            Question::create($question);
        }
    }
}
