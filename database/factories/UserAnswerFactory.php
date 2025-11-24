<?php

namespace Database\Factories;

use App\Models\UserAnswer;
use App\Models\ExamAttempt;
use App\Models\Question;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserAnswerFactory extends Factory
{
    protected $model = UserAnswer::class;

    public function definition(): array
    {
        $isCorrect = $this->faker->boolean();

        return [
            'exam_attempt_id' => ExamAttempt::factory(),
            'question_id' => Question::factory(),

            'answer' => $this->faker->sentence(),
            'calculation' => $this->faker->optional()->paragraph(),

            'correct' => $isCorrect,
            'points_earned' => $isCorrect
                ? $this->faker->randomFloat(2, 0.5, 2)
                : 0,

            'time_spent' => $this->faker->numberBetween(5, 120),

            'marked' => $this->faker->boolean(20),
        ];
    }
}
