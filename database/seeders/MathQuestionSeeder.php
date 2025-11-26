<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Package;
use App\Models\Question;

class MathQuestionSeeder extends Seeder
{
    public function run(): void
    {
        // Create class level categories
        $categories = [
            ['name' => 'Class 1', 'slug' => 'class-1', 'description' => 'Basic math for Class 1 students (ages 6-7)', 'order' => 1, 'status' => 'active'],
            ['name' => 'Class 2', 'slug' => 'class-2', 'description' => 'Math for Class 2 students (ages 7-8)', 'order' => 2, 'status' => 'active'],
            ['name' => 'Class 3', 'slug' => 'class-3', 'description' => 'Math for Class 3 students (ages 8-9)', 'order' => 3, 'status' => 'active'],
            ['name' => 'Class 4', 'slug' => 'class-4', 'description' => 'Math for Class 4 students (ages 9-10)', 'order' => 4, 'status' => 'active'],
            ['name' => 'Class 5', 'slug' => 'class-5', 'description' => 'Math for Class 5 students (ages 10-11)', 'order' => 5, 'status' => 'active']
        ];

        $createdCategories = [];
        foreach ($categories as $category) {
            $createdCategories[$category['slug']] = Category::create($category);
        }

        // Create packages
        $packages = [
            ['category_id' => $createdCategories['class-1']->id, 'name' => 'Numbers and Counting', 'slug' => 'class-1-numbers-counting', 'description' => 'Learn numbers, counting, and basic addition', 'instructions' => 'Count carefully and write your answers', 'features' => ['10+ questions', 'Visual aids'], 'passing_score' => 70.00, 'duration' => 900, 'price' => 4.99, 'billing_interval' => 'one_time', 'order' => 1, 'status' => 'active'],
            ['category_id' => $createdCategories['class-2']->id, 'name' => 'Addition and Subtraction', 'slug' => 'class-2-addition-subtraction', 'description' => 'Practice two-digit addition and subtraction', 'instructions' => 'Show your work and check your answers', 'features' => ['15+ questions', 'Step-by-step guidance'], 'passing_score' => 70.00, 'duration' => 1200, 'price' => 5.99, 'billing_interval' => 'one_time', 'order' => 1, 'status' => 'active'],
            ['category_id' => $createdCategories['class-3']->id, 'name' => 'Multiplication Basics', 'slug' => 'class-3-multiplication', 'description' => 'Learn multiplication tables and basic division', 'instructions' => 'Use multiplication tables to help solve problems', 'features' => ['20+ questions', 'Times tables'], 'passing_score' => 75.00, 'duration' => 1500, 'price' => 6.99, 'billing_interval' => 'one_time', 'order' => 1, 'status' => 'active'],
            ['category_id' => $createdCategories['class-4']->id, 'name' => 'Fractions and Decimals', 'slug' => 'class-4-fractions-decimals', 'description' => 'Introduction to fractions and decimals', 'instructions' => 'Convert between fractions and decimals when needed', 'features' => ['25+ questions', 'Visual fractions'], 'passing_score' => 75.00, 'duration' => 1800, 'price' => 7.99, 'billing_interval' => 'one_time', 'order' => 1, 'status' => 'active'],
            ['category_id' => $createdCategories['class-5']->id, 'name' => 'Advanced Operations', 'slug' => 'class-5-advanced-operations', 'description' => 'Complex fractions, percentages, and geometry basics', 'instructions' => 'Apply multiple concepts to solve problems', 'features' => ['30+ questions', 'Problem solving'], 'passing_score' => 80.00, 'duration' => 2100, 'price' => 8.99, 'billing_interval' => 'one_time', 'order' => 1, 'status' => 'active']
        ];

        $createdPackages = [];
        foreach ($packages as $package) {
            $createdPackages[$package['slug']] = Package::create($package);
        }

        // Create questions
        $this->createClass1Questions($createdPackages['class-1-numbers-counting']->id);
        $this->createClass2Questions($createdPackages['class-2-addition-subtraction']->id);
        $this->createClass3Questions($createdPackages['class-3-multiplication']->id);
        $this->createClass4Questions($createdPackages['class-4-fractions-decimals']->id);
        $this->createClass5Questions($createdPackages['class-5-advanced-operations']->id);
    }

    private function createClass1Questions($packageId): void
    {
        $questions = [
            ['question_text' => 'How many apples are there? 🍎🍎🍎🍎🍎', 'type' => 'multiple_choice', 'options' => [['value' => 'a', 'label' => '3'], ['value' => 'b', 'label' => '4'], ['value' => 'c', 'label' => '5'], ['value' => 'd', 'label' => '6']], 'answers' => ['c'], 'difficulty' => 'easy', 'explanation' => 'Count each apple: 5 apples.', 'order' => 1, 'points' => 1, 'estimated_time' => 30, 'status' => 'active'],
            ['question_text' => 'What is 2 + 3?', 'type' => 'calculation', 'answers' => ['5'], 'calculation' => '2+3=5', 'difficulty' => 'easy', 'explanation' => '2 plus 3 equals 5', 'order' => 2, 'points' => 1, 'estimated_time' => 30, 'status' => 'active'],
            ['question_text' => 'Count the stars: ⭐⭐⭐⭐', 'type' => 'multiple_choice', 'options' => [['value' => 'a', 'label' => '3'], ['value' => 'b', 'label' => '4'], ['value' => 'c', 'label' => '5'], ['value' => 'd', 'label' => '6']], 'answers' => ['b'], 'difficulty' => 'easy', 'explanation' => 'There are 4 stars', 'order' => 3, 'points' => 1, 'estimated_time' => 30, 'status' => 'active'],
            ['question_text' => 'What comes after 7?', 'type' => 'multiple_choice', 'options' => [['value' => 'a', 'label' => '6'], ['value' => 'b', 'label' => '7'], ['value' => 'c', 'label' => '8'], ['value' => 'd', 'label' => '9']], 'answers' => ['c'], 'difficulty' => 'easy', 'explanation' => '8 comes after 7', 'order' => 4, 'points' => 1, 'estimated_time' => 30, 'status' => 'active'],
            ['question_text' => 'Add 1 + 1', 'type' => 'calculation', 'answers' => ['2'], 'calculation' => '1+1=2', 'difficulty' => 'easy', 'explanation' => '1 plus 1 equals 2', 'order' => 5, 'points' => 1, 'estimated_time' => 30, 'status' => 'active']
        ];

        foreach ($questions as $question) {
            $question['package_id'] = $packageId;
            Question::create($question);
        }
    }

    private function createClass2Questions($packageId): void
    {
        $questions = [
            ['question_text' => 'What is 25 + 13?', 'type' => 'multiple_choice', 'options' => [['value' => 'a', 'label' => '36'], ['value' => 'b', 'label' => '38'], ['value' => 'c', 'label' => '40'], ['value' => 'd', 'label' => '42']], 'answers' => ['b'], 'difficulty' => 'easy', 'explanation' => '25+13=38', 'order' => 1, 'points' => 2, 'estimated_time' => 45, 'status' => 'active'],
            ['question_text' => 'What is 64 - 27?', 'type' => 'calculation', 'answers' => ['37'], 'calculation' => '64-27=37', 'difficulty' => 'medium', 'explanation' => 'Subtracting gives 37', 'order' => 2, 'points' => 2, 'estimated_time' => 60, 'status' => 'active'],
            ['question_text' => 'Add 34 + 21', 'type' => 'calculation', 'answers' => ['55'], 'calculation' => '34+21=55', 'difficulty' => 'easy', 'explanation' => '34+21=55', 'order' => 3, 'points' => 2, 'estimated_time' => 45, 'status' => 'active'],
            ['question_text' => 'Subtract 50 - 19', 'type' => 'calculation', 'answers' => ['31'], 'calculation' => '50-19=31', 'difficulty' => 'easy', 'explanation' => '50-19=31', 'order' => 4, 'points' => 2, 'estimated_time' => 45, 'status' => 'active'],
            ['question_text' => 'What is 12 + 15?', 'type' => 'calculation', 'answers' => ['27'], 'calculation' => '12+15=27', 'difficulty' => 'easy', 'explanation' => '12+15=27', 'order' => 5, 'points' => 2, 'estimated_time' => 45, 'status' => 'active']
        ];

        foreach ($questions as $question) {
            $question['package_id'] = $packageId;
            Question::create($question);
        }
    }

    private function createClass3Questions($packageId): void
    {
        $questions = [
            ['question_text' => 'What is 7 × 6?', 'type' => 'multiple_choice', 'options' => [['value' => 'a', 'label' => '40'], ['value' => 'b', 'label' => '42'], ['value' => 'c', 'label' => '45'], ['value' => 'd', 'label' => '48']], 'answers' => ['b'], 'difficulty' => 'easy', 'explanation' => '7x6=42', 'order' => 1, 'points' => 2, 'estimated_time' => 45, 'status' => 'active'],
            ['question_text' => 'What is 24 ÷ 4?', 'type' => 'calculation', 'answers' => ['6'], 'calculation' => '24/4=6', 'difficulty' => 'easy', 'explanation' => '24 divided by 4 is 6', 'order' => 2, 'points' => 2, 'estimated_time' => 45, 'status' => 'active'],
            ['question_text' => 'Multiply 5 × 8', 'type' => 'calculation', 'answers' => ['40'], 'calculation' => '5*8=40', 'difficulty' => 'easy', 'explanation' => '5*8=40', 'order' => 3, 'points' => 2, 'estimated_time' => 45, 'status' => 'active'],
            ['question_text' => 'Divide 36 ÷ 6', 'type' => 'calculation', 'answers' => ['6'], 'calculation' => '36/6=6', 'difficulty' => 'easy', 'explanation' => '36/6=6', 'order' => 4, 'points' => 2, 'estimated_time' => 45, 'status' => 'active'],
            ['question_text' => 'Multiply 9 × 3', 'type' => 'calculation', 'answers' => ['27'], 'calculation' => '9*3=27', 'difficulty' => 'easy', 'explanation' => '9*3=27', 'order' => 5, 'points' => 2, 'estimated_time' => 45, 'status' => 'active']
        ];

        foreach ($questions as $question) {
            $question['package_id'] = $packageId;
            Question::create($question);
        }
    }

    private function createClass4Questions($packageId): void
    {
        $questions = [
            ['question_text' => 'Which fraction is larger: 1/2 or 3/4?', 'type' => 'multiple_choice', 'options' => [['value' => 'a', 'label' => '1/2'], ['value' => 'b', 'label' => '3/4'], ['value' => 'c', 'label' => 'They are equal'], ['value' => 'd', 'label' => 'Cannot compare']], 'answers' => ['b'], 'difficulty' => 'medium', 'explanation' => '3/4>1/2', 'order' => 1, 'points' => 3, 'estimated_time' => 60, 'status' => 'active'],
            ['question_text' => 'What is 1/4 + 1/2?', 'type' => 'calculation', 'answers' => ['3/4'], 'calculation' => '1/4+1/2=3/4', 'difficulty' => 'medium', 'explanation' => '1/4+1/2=3/4', 'order' => 2, 'points' => 3, 'estimated_time' => 75, 'status' => 'active'],
            ['question_text' => 'Convert 0.5 to a fraction', 'type' => 'calculation', 'answers' => ['1/2'], 'calculation' => '0.5=1/2', 'difficulty' => 'medium', 'explanation' => '0.5=1/2', 'order' => 3, 'points' => 3, 'estimated_time' => 60, 'status' => 'active'],
            ['question_text' => 'Add 2/3 + 1/3', 'type' => 'calculation', 'answers' => ['1'], 'calculation' => '2/3+1/3=1', 'difficulty' => 'medium', 'explanation' => '2/3+1/3=1', 'order' => 4, 'points' => 3, 'estimated_time' => 60, 'status' => 'active'],
            ['question_text' => 'Which is smaller: 2/5 or 3/7?', 'type' => 'multiple_choice', 'options' => [['value' => 'a', 'label' => '2/5'], ['value' => 'b', 'label' => '3/7'], ['value' => 'c', 'label' => 'Equal'], ['value' => 'd', 'label' => 'Cannot compare']], 'answers' => ['b'], 'difficulty' => 'medium', 'explanation' => '2/5≈0.4, 3/7≈0.428. 2/5<3/7', 'order' => 5, 'points' => 3, 'estimated_time' => 60, 'status' => 'active']
        ];

        foreach ($questions as $question) {
            $question['package_id'] = $packageId;
            Question::create($question);
        }
    }

    private function createClass5Questions($packageId): void
    {
        $questions = [
            ['question_text' => 'What is 1/4 as a percentage?', 'type' => 'multiple_choice', 'options' => [['value' => 'a', 'label' => '20%'], ['value' => 'b', 'label' => '25%'], ['value' => 'c', 'label' => '30%'], ['value' => 'd', 'label' => '40%']], 'answers' => ['b'], 'difficulty' => 'medium', 'explanation' => '1/4=25%', 'order' => 1, 'points' => 3, 'estimated_time' => 60, 'status' => 'active'],
            ['question_text' => 'A rectangle has length 8 cm and width 5 cm. What is its area?', 'type' => 'calculation', 'answers' => ['40'], 'calculation' => '8*5=40', 'difficulty' => 'easy', 'explanation' => 'Area=length*width=40', 'order' => 2, 'points' => 2, 'estimated_time' => 60, 'status' => 'active'],
            ['question_text' => 'Convert 3/5 to percentage', 'type' => 'calculation', 'answers' => ['60'], 'calculation' => '3/5*100=60', 'difficulty' => 'medium', 'explanation' => '3/5=60%', 'order' => 3, 'points' => 3, 'estimated_time' => 60, 'status' => 'active'],
            ['question_text' => 'Area of square with side 6', 'type' => 'calculation', 'answers' => ['36'], 'calculation' => '6*6=36', 'difficulty' => 'easy', 'explanation' => '6*6=36', 'order' => 4, 'points' => 2, 'estimated_time' => 60, 'status' => 'active'],
            ['question_text' => 'Convert 7/10 to percentage', 'type' => 'calculation', 'answers' => ['70'], 'calculation' => '7/10*100=70', 'difficulty' => 'medium', 'explanation' => '7/10=70%', 'order' => 5, 'points' => 3, 'estimated_time' => 60, 'status' => 'active']
        ];

        foreach ($questions as $question) {
            $question['package_id'] = $packageId;
            Question::create($question);
        }
    }
}
