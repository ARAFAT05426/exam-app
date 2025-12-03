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
        // Create class level categories for Class 3 and 4
        $class3Category = Category::create([
            'name' => 'Class 3',
            'slug' => 'class-3',
            'description' => 'Math for Class 3 students (ages 8-9)',
            'order' => 3,
            'status' => 'active'
        ]);
        $class4Category = Category::create([
            'name' => 'Class 4',
            'slug' => 'class-4',
            'description' => 'Math for Class 4 students (ages 9-10)',
            'order' => 4,
            'status' => 'active'
        ]);

        // --- Create Packages for Class 3 ---
        $class3Package1 = Package::create([
            'category_id' => $class3Category->id,
            'name' => 'Multiplication and Division Mastery',
            'slug' => 'class-3-multiplication-division',
            'description' => 'Master multiplication tables, solve basic division problems, and tackle word problems.',
            'instructions' => 'Read each question carefully. For word problems, identify the correct operation (multiply or divide) before solving.',
            'features' => ['15+ questions', 'Multiplication tables', 'Basic division', 'Word problems', 'Step-by-step solutions'],
            'passing_score' => 75.00,
            'duration' => 30,
            'price' => 6.99,
            'billing_interval' => 'one_time',
            'order' => 1,
            'status' => 'active'
        ]);
        $class3Package2 = Package::create([
            'category_id' => $class3Category->id,
            'name' => 'Introduction to Fractions and Measurement',
            'slug' => 'class-3-fractions-measurement',
            'description' => 'Learn the basics of fractions, understand simple measurements, and solve related problems.',
            'instructions' => 'Use visual aids to help understand fractions. Pay attention to units (cm, g, kg).',
            'features' => ['15+ questions', 'Simple fractions', 'Length and mass', 'Visual problems', 'Unit conversion'],
            'passing_score' => 75.00,
            'duration' => 30,
            'price' => 6.99,
            'billing_interval' => 'one_time',
            'order' => 2,
            'status' => 'active'
        ]);

        // --- Create Packages for Class 4 ---
        $class4Package1 = Package::create([
            'category_id' => $class4Category->id,
            'name' => 'Advanced Multiplication and Long Division',
            'slug' => 'class-4-advanced-operations',
            'description' => 'Tackle multi-digit multiplication and master the steps of long division.',
            'instructions' => 'Show your work for long division problems. Check your answers when possible.',
            'features' => ['20+ questions', 'Multi-digit multiplication', 'Long division', 'Problem solving', 'Remainders'],
            'passing_score' => 75.00,
            'duration' => 35,
            'price' => 7.99,
            'billing_interval' => 'one_time',
            'order' => 1,
            'status' => 'active'
        ]);
        $class4Package2 = Package::create([
            'category_id' => $class4Category->id,
            'name' => 'Fractions and Decimals',
            'slug' => 'class-4-fractions-decimals',
            'description' => 'Deepen understanding of fractions, including equivalence and operations, and learn to work with decimals.',
            'instructions' => 'Pay close attention to the place value in decimals. Find a common denominator for fraction operations.',
            'features' => ['20+ questions', 'Equivalent fractions', 'Adding/Subtracting fractions', 'Decimal conversion', 'Comparing decimals'],
            'passing_score' => 75.00,
            'duration' => 35,
            'price' => 7.99,
            'billing_interval' => 'one_time',
            'order' => 2,
            'status' => 'active'
        ]);

        // --- Create Questions for all Packages ---
        $this->createClass3MultiplicationQuestions($class3Package1->id);
        $this->createClass3FractionsQuestions($class3Package2->id);
        $this->createClass4AdvancedQuestions($class4Package1->id);
        $this->createClass4FractionsQuestions($class4Package2->id);
    }

    private function createClass3MultiplicationQuestions($packageId): void
    {
        $questions = [
            // --- Basic Multiplication ---
            ['question_text' => 'What is 7 × 6?', 'type' => 'multiple_choice', 'options' => ['40', '42', '45', '48'], 'answers' => ['42'], 'difficulty' => 'easy', 'explanation' => '7 x 6 = 42.', 'order' => 1, 'points' => 2, 'estimated_time' => 45, 'status' => 'active'],
            ['question_text' => 'Multiply 8 × 8.', 'type' => 'calculation', 'answers' => ['64'], 'calculation' => '8 x 8 = 64', 'difficulty' => 'easy', 'explanation' => '8 times 8 is 64.', 'order' => 2, 'points' => 2, 'estimated_time' => 45, 'status' => 'active'],
            ['question_text' => 'What is the product of 5 and 9?', 'type' => 'calculation', 'answers' => ['45'], 'calculation' => '5 x 9 = 45', 'difficulty' => 'easy', 'explanation' => '"Product" means the result of multiplication. 5 x 9 = 45.', 'order' => 3, 'points' => 2, 'estimated_time' => 45, 'status' => 'active'],
            ['question_text' => 'Which of the following is equal to 6 x 7?', 'type' => 'multiple_choice', 'options' => ['13', '21', '42', '49'], 'answers' => ['42'], 'difficulty' => 'easy', 'explanation' => '6 x 7 = 42.', 'order' => 4, 'points' => 2, 'estimated_time' => 45, 'status' => 'active'],

            // --- Basic Division ---
            ['question_text' => 'What is 24 ÷ 4?', 'type' => 'multiple_choice', 'options' => ['5', '6', '7', '8'], 'answers' => ['6'], 'difficulty' => 'easy', 'explanation' => '24 divided by 4 is 6.', 'order' => 5, 'points' => 2, 'estimated_time' => 45, 'status' => 'active'],
            ['question_text' => 'Divide 56 by 8.', 'type' => 'calculation', 'answers' => ['7'], 'calculation' => '56 / 8 = 7', 'difficulty' => 'easy', 'explanation' => '56 divided by 8 is 7.', 'order' => 6, 'points' => 2, 'estimated_time' => 45, 'status' => 'active'],
            ['question_text' => 'Find the quotient: 81 ÷ 9.', 'type' => 'calculation', 'answers' => ['9'], 'calculation' => '81 / 9 = 9', 'difficulty' => 'easy', 'explanation' => '"Quotient" is the result of a division. 81 divided by 9 is 9.', 'order' => 7, 'points' => 2, 'estimated_time' => 45, 'status' => 'active'],

            // --- Missing Factor / Inverse Operations ---
            ['question_text' => 'Fill in the blank: 6 × __ = 54', 'type' => 'calculation', 'answers' => ['9'], 'calculation' => '54 / 6 = 9', 'difficulty' => 'medium', 'explanation' => 'To find the missing number, you can divide 54 by 6. 54 ÷ 6 = 9.', 'order' => 8, 'points' => 3, 'estimated_time' => 60, 'status' => 'active'],
            ['question_text' => 'Which number completes the equation: __ ÷ 7 = 4', 'type' => 'multiple_choice', 'options' => ['21', '24', '28', '32'], 'answers' => ['28'], 'difficulty' => 'medium', 'explanation' => 'To find the number, you multiply 7 by 4. 7 x 4 = 28.', 'order' => 9, 'points' => 3, 'estimated_time' => 60, 'status' => 'active'],

            // --- Word Problems ---
            ['question_text' => 'A baker makes 4 trays of muffins. If there are 6 muffins on each tray, how many muffins did he bake in total?', 'type' => 'calculation', 'answers' => ['24'], 'calculation' => '4 trays x 6 muffins/tray = 24 muffins', 'difficulty' => 'medium', 'explanation' => 'This is a multiplication problem. You need to find the total of 4 groups of 6. 4 x 6 = 24.', 'order' => 10, 'points' => 3, 'estimated_time' => 90, 'status' => 'active'],
            ['question_text' => 'There are 35 students in a class. They are divided into 5 equal teams for a game. How many students are on each team?', 'type' => 'multiple_choice', 'options' => ['5', '6', '7', '8'], 'answers' => ['7'], 'difficulty' => 'medium', 'explanation' => 'This is a division problem. You need to share 35 students into 5 equal groups. 35 ÷ 5 = 7.', 'order' => 11, 'points' => 3, 'estimated_time' => 90, 'status' => 'active'],
            ['question_text' => 'A movie ticket costs $9. How much would it cost for a family of 4 to go to the movies?', 'type' => 'calculation', 'answers' => ['36'], 'calculation' => '$9 x 4 = $36', 'difficulty' => 'medium', 'explanation' => 'This is a multiplication problem. 4 tickets at $9 each is 4 x 9 = $36.', 'order' => 12, 'points' => 3, 'estimated_time' => 90, 'status' => 'active'],
        ];
        foreach ($questions as $question) {
            $question['package_id'] = $packageId;
            Question::create($question);
        }
    }

    private function createClass3FractionsQuestions($packageId): void
    {
        $questions = [
            ['question_text' => 'What fraction of the pizza is left? 🍕🍕🍕🍕', 'type' => 'multiple_choice', 'options' => ['1/2', '1/3', '1/4', '1/5'], 'answers' => ['1/4'], 'difficulty' => 'easy', 'explanation' => '1 piece is left out of 4, so it is 1/4.', 'order' => 1, 'points' => 2, 'estimated_time' => 45, 'status' => 'active'],
            ['question_text' => 'Which fraction is larger: 2/8 or 3/8?', 'type' => 'multiple_choice', 'options' => ['2/8', '3/8', 'They are equal'], 'answers' => ['3/8'], 'difficulty' => 'easy', 'explanation' => 'When the bottom number (denominator) is the same, the larger top number (numerator) is the larger fraction.', 'order' => 2, 'points' => 2, 'estimated_time' => 45, 'status' => 'active'],
            ['question_text' => 'What is 1/4 + 2/4?', 'type' => 'calculation', 'answers' => ['3/4'], 'calculation' => '1/4 + 2/4 = 3/4', 'difficulty' => 'medium', 'explanation' => 'Add the top numbers: 1 + 2 = 3. Keep the bottom number the same: 4.', 'order' => 3, 'points' => 3, 'estimated_time' => 60, 'status' => 'active'],
            ['question_text' => 'A book has 100 pages. You have read 1/2 of the book. How many pages have you read?', 'type' => 'calculation', 'answers' => ['50'], 'calculation' => '1/2 of 100 is 100 / 2 = 50.', 'difficulty' => 'medium', 'explanation' => 'To find 1/2 of 100, you divide 100 by 2, which is 50.', 'order' => 4, 'points' => 3, 'estimated_time' => 75, 'status' => 'active'],
            ['question_text' => 'Subtract 5/6 - 2/6.', 'type' => 'calculation', 'answers' => ['3/6'], 'calculation' => '5/6 - 2/6 = 3/6', 'difficulty' => 'medium', 'explanation' => 'Subtract the top numbers: 5 - 2 = 3. Keep the bottom number the same: 6.', 'order' => 5, 'points' => 3, 'estimated_time' => 60, 'status' => 'active'],
            ['question_text' => 'A ribbon is 20 cm long. You cut off 5 cm. What fraction of the ribbon is left?', 'type' => 'calculation', 'answers' => ['3/4'], 'calculation' => '20 - 5 = 15 cm left. 15/20 simplifies to 3/4.', 'difficulty' => 'medium', 'explanation' => '15 cm is left out of 20 cm. The fraction is 15/20, which simplifies to 3/4 by dividing both by 5.', 'order' => 6, 'points' => 3, 'estimated_time' => 75, 'status' => 'active'],
            ['question_text' => 'Which of these is an equivalent fraction to 1/2?', 'type' => 'multiple_choice', 'options' => ['2/5', '3/6', '2/3', '3/5'], 'answers' => ['3/6'], 'difficulty' => 'medium', 'explanation' => 'If you multiply the top and bottom of 1/2 by 3, you get 3/6.', 'order' => 7, 'points' => 3, 'estimated_time' => 60, 'status' => 'active'],
            ['question_text' => 'What is 1/4 of 20?', 'type' => 'calculation', 'answers' => ['5'], 'calculation' => '20 / 4 = 5', 'difficulty' => 'medium', 'explanation' => 'To find 1/4 of 20, you divide 20 by 4.', 'order' => 8, 'points' => 3, 'estimated_time' => 75, 'status' => 'active'],
            ['question_text' => 'Which is longer: 1/2 of a meter or 60 cm?', 'type' => 'multiple_choice', 'options' => ['1/2 meter', '60 cm', 'They are equal'], 'answers' => ['60 cm'], 'difficulty' => 'hard', 'explanation' => '1/2 of a meter is 50 cm (since 1 meter = 100 cm). 60 cm is longer than 50 cm.', 'order' => 9, 'points' => 4, 'estimated_time' => 90, 'status' => 'active'],
            ['question_text' => 'A bag has 12 marbles. 1/3 of them are blue. How many blue marbles are there?', 'type' => 'calculation', 'answers' => ['4'], 'calculation' => '1/3 of 12 is 12 / 3 = 4.', 'difficulty' => 'medium', 'explanation' => 'To find 1/3 of 12, you divide 12 by 3.', 'order' => 10, 'points' => 3, 'estimated_time' => 75, 'status' => 'active'],
        ];
        foreach ($questions as $question) {
            $question['package_id'] = $packageId;
            Question::create($question);
        }
    }

    private function createClass4AdvancedQuestions($packageId): void
    {
        $questions = [
            ['question_text' => 'What is 34 × 25?', 'type' => 'calculation', 'answers' => ['850'], 'calculation' => '34 x 25 = 850', 'difficulty' => 'medium', 'explanation' => 'Use the standard multiplication algorithm.', 'order' => 1, 'points' => 3, 'estimated_time' => 120, 'status' => 'active'],
            ['question_text' => 'Solve: 486 ÷ 6', 'type' => 'calculation', 'answers' => ['81'], 'calculation' => '486 / 6 = 81', 'difficulty' => 'medium', 'explanation' => 'Use long division. 6 goes into 48 eight times, and 6 goes into 6 one time.', 'order' => 2, 'points' => 3, 'estimated_time' => 120, 'status' => 'active'],
            ['question_text' => 'Calculate 507 × 4.', 'type' => 'calculation', 'answers' => ['2028'], 'calculation' => '507 x 4 = 2028', 'difficulty' => 'medium', 'explanation' => 'Remember to multiply the 0 in the hundreds place.', 'order' => 3, 'points' => 3, 'estimated_time' => 120, 'status' => 'active'],
            ['question_text' => 'What is the remainder when 150 is divided by 7?', 'type' => 'multiple_choice', 'options' => ['1', '2', '3', '4'], 'answers' => ['3'], 'difficulty' => 'medium', 'explanation' => '150 ÷ 7 = 21 with a remainder of 3 (since 21 x 7 = 147).', 'order' => 4, 'points' => 3, 'estimated_time' => 90, 'status' => 'active'],
            ['question_text' => 'A school buys 15 boxes of pencils. Each box has 24 pencils. How many pencils did the school buy?', 'type' => 'calculation', 'answers' => ['360'], 'calculation' => '15 x 24 = 360', 'difficulty' => 'hard', 'explanation' => 'This is a multiplication problem: 15 boxes x 24 pencils/box = 360 pencils.', 'order' => 5, 'points' => 4, 'estimated_time' => 150, 'status' => 'active'],
            ['question_text' => 'Solve: 6408 ÷ 8', 'type' => 'calculation', 'answers' => ['801'], 'calculation' => '6408 / 8 = 801', 'difficulty' => 'hard', 'explanation' => 'Use long division. 8 goes into 64 eight times, 8 goes into 0 zero times, and 8 goes into 8 one time.', 'order' => 6, 'points' => 4, 'estimated_time' => 150, 'status' => 'active'],
            ['question_text' => 'A farmer has 500 apples. He packs them into bags of 8. How many full bags can he pack?', 'type' => 'calculation', 'answers' => ['62'], 'calculation' => '500 / 8 = 62 with a remainder of 4.', 'difficulty' => 'hard', 'explanation' => 'Divide 500 by 8. You get 62 full bags with 4 apples left over.', 'order' => 7, 'points' => 4, 'estimated_time' => 150, 'status' => 'active'],
            ['question_text' => 'Multiply 72 by 30.', 'type' => 'calculation', 'answers' => ['2160'], 'calculation' => '72 x 30 = 2160', 'difficulty' => 'medium', 'explanation' => 'You can multiply 72 by 3, which is 216, and then add a zero.', 'order' => 8, 'points' => 3, 'estimated_time' => 90, 'status' => 'active'],
            ['question_text' => 'A theater has 25 rows with 18 seats in each row. How many seats are in the theater?', 'type' => 'calculation', 'answers' => ['450'], 'calculation' => '25 x 18 = 450', 'difficulty' => 'hard', 'explanation' => 'Multiply the number of rows by the number of seats per row.', 'order' => 9, 'points' => 4, 'estimated_time' => 150, 'status' => 'active'],
            ['question_text' => 'What is 900 ÷ 12?', 'type' => 'calculation', 'answers' => ['75'], 'calculation' => '900 / 12 = 75', 'difficulty' => 'hard', 'explanation' => 'Use long division to find the quotient.', 'order' => 10, 'points' => 4, 'estimated_time' => 150, 'status' => 'active'],
        ];
        foreach ($questions as $question) {
            $question['package_id'] = $packageId;
            Question::create($question);
        }
    }

    private function createClass4FractionsQuestions($packageId): void
    {
        $questions = [
            ['question_text' => 'Which fraction is equivalent to 1/2?', 'type' => 'multiple_choice', 'options' => ['2/5', '3/6', '2/3', '3/5'], 'answers' => ['3/6'], 'difficulty' => 'easy', 'explanation' => 'If you multiply the top and bottom of 1/2 by 3, you get 3/6.', 'order' => 1, 'points' => 2, 'estimated_time' => 60, 'status' => 'active'],
            ['question_text' => 'Convert the decimal 0.75 to a fraction.', 'type' => 'calculation', 'answers' => ['3/4'], 'calculation' => '0.75 is 75 hundredths, which is 75/100. This simplifies to 3/4.', 'difficulty' => 'medium', 'explanation' => '0.75 means 75/100. Simplify this fraction by dividing both numbers by 25 to get 3/4.', 'order' => 2, 'points' => 3, 'estimated_time' => 75, 'status' => 'active'],
            ['question_text' => 'Which is larger: 2/3 or 0.6?', 'type' => 'multiple_choice', 'options' => ['2/3', '0.6', 'They are equal'], 'answers' => ['2/3'], 'difficulty' => 'medium', 'explanation' => 'Convert 2/3 to a decimal: 2 ÷ 3 ≈ 0.67. Since 0.67 is greater than 0.6, 2/3 is larger.', 'order' => 3, 'points' => 3, 'estimated_time' => 90, 'status' => 'active'],
            ['question_text' => 'What is 1/2 + 1/3?', 'type' => 'calculation', 'answers' => ['5/6'], 'calculation' => '1/2 + 1/3 = 3/6 + 2/6 = 5/6', 'difficulty' => 'medium', 'explanation' => 'Find a common denominator (6). Convert fractions: 1/2=3/6, 1/3=2/6. Add: 3/6+2/6=5/6.', 'order' => 4, 'points' => 3, 'estimated_time' => 90, 'status' => 'active'],
            ['question_text' => 'Subtract 3/4 - 1/8.', 'type' => 'calculation', 'answers' => ['5/8'], 'calculation' => '3/4 - 1/8 = 6/8 - 1/8 = 5/8', 'difficulty' => 'hard', 'explanation' => 'Find a common denominator (8). Convert 3/4 to 6/8. Then subtract: 6/8 - 1/8 = 5/8.', 'order' => 5, 'points' => 4, 'estimated_time' => 120, 'status' => 'active'],
            ['question_text' => 'Write 4 and 1/5 as an improper fraction.', 'type' => 'calculation', 'answers' => ['21/5'], 'calculation' => '(4 x 5 + 1) / 5 = 21/5', 'difficulty' => 'medium', 'explanation' => 'Multiply the whole number by the denominator (4 x 5 = 20) and add the numerator (20 + 1 = 21). Keep the denominator.', 'order' => 6, 'points' => 3, 'estimated_time' => 90, 'status' => 'active'],
            ['question_text' => 'Add 2 1/2 + 3 1/2.', 'type' => 'calculation', 'answers' => ['6'], 'calculation' => '2 + 3 = 5. 1/2 + 1/2 = 1. 5 + 1 = 6.', 'difficulty' => 'medium', 'explanation' => 'Add the whole numbers (2+3=5) and the fractions (1/2+1/2=1). Then add the results (5+1=6).', 'order' => 7, 'points' => 3, 'estimated_time' => 90, 'status' => 'active'],
            ['question_text' => 'Which decimal is the smallest: 0.5, 0.05, 0.55?', 'type' => 'multiple_choice', 'options' => ['0.5', '0.05', '0.55'], 'answers' => ['0.05'], 'difficulty' => 'medium', 'explanation' => 'Look at the place value. 5 hundredths (0.05) is smaller than 5 tenths (0.5).', 'order' => 8, 'points' => 3, 'estimated_time' => 75, 'status' => 'active'],
            ['question_text' => 'What is 5/10 written in its simplest form?', 'type' => 'calculation', 'answers' => ['1/2'], 'calculation' => '5/10 simplifies to 1/2 by dividing both top and bottom by 5.', 'difficulty' => 'easy', 'explanation' => 'Divide both the numerator and the denominator by their greatest common divisor, which is 5.', 'order' => 9, 'points' => 2, 'estimated_time' => 60, 'status' => 'active'],
            ['question_text' => 'A jar is filled 3/4 of the way with water. What fraction of the jar is empty?', 'type' => 'calculation', 'answers' => ['1/4'], 'calculation' => '1 - 3/4 = 4/4 - 3/4 = 1/4', 'difficulty' => 'medium', 'explanation' => 'A full jar is 4/4. Subtract the amount of water (3/4) from the total (4/4) to find the empty part.', 'order' => 10, 'points' => 3, 'estimated_time' => 90, 'status' => 'active'],
        ];
        foreach ($questions as $question) {
            $question['package_id'] = $packageId;
            Question::create($question);
        }
    }
}
