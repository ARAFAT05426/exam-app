<?php

namespace Database\Factories;

use App\Models\Package;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Question>
 */
class QuestionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = $this->faker->sentence(6);
        // Updated question types to better match the migration's examples
        $questionType = $this->faker->randomElement(['multiple_choice', 'fill_in_the_blank', 'text', 'calculation']);

        // Generate options for multiple choice questions
        $options = $questionType === 'multiple_choice' ? [
            ['value' => 'a', 'label' => $this->faker->sentence(3)],
            ['value' => 'b', 'label' => $this->faker->sentence(3)],
            ['value' => 'c', 'label' => $this->faker->sentence(3)],
            ['value' => 'd', 'label' => $this->faker->sentence(3)],
        ] : null;

        // Generate answers based on the question type
        $answers = match ($questionType) {
            'multiple_choice' => $this->faker->randomElement([
                [$this->faker->randomElement(array_column($options, 'value'))], // One correct answer
                $this->faker->randomElements(array_column($options, 'value'), $this->faker->numberBetween(1, 2)), // One or two correct answers
            ]),
            'fill_in_the_blank' => $this->faker->randomElement([
                [$this->faker->word],
                [$this->faker->year, $this->faker->year],
                [$this->faker->city, $this->faker->city . ' City'],
            ]),
            'text' => $this->faker->randomElement([
                [$this->faker->sentence(3)],
                [$this->faker->sentence(3), $this->faker->sentence(3)],
            ]),
            'calculation' => [(string)$this->faker->numberBetween(100, 999)],
            default => null,
        };

        return [
            'package_id' => Package::inRandomOrder()->first()->id,
            'title' => $title,
            'slug' => Str::slug($title),
            'order' => $this->faker->numberBetween(1, 100),
            'points' => $this->faker->numberBetween(1, 10),
            'estimated_time' => $this->faker->numberBetween(30, 600), // Time in seconds
            'question_text' => $this->faker->paragraph(3),
            'context' => $this->faker->optional(0.7)->paragraph(2),
            'instructions' => $this->faker->optional(0.6)->paragraph(1),
            'type' => $questionType,
            'options' => $options,
            'answers' => $answers,
            'calculation' => $questionType === 'calculation' ?
                "Step 1: " . $this->faker->sentence(2) . "\nStep 2: " . $this->faker->sentence(2) . "\nStep 3: " . $this->faker->sentence(2) :
                null,
            'difficulty' => $this->faker->randomElement(['easy', 'medium', 'hard']),
            'hint' => $this->faker->optional(0.5)->sentence(3),
            'explanation' => $this->faker->paragraph(2),
            'status' => $this->faker->randomElement(['active', 'draft', 'archived']),
        ];
    }
}
