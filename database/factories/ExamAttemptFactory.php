<?php

namespace Database\Factories;

use App\Models\ExamAttempt;
use App\Models\User;
use App\Models\Package;
use Illuminate\Database\Eloquent\Factories\Factory;

class ExamAttemptFactory extends Factory
{
    protected $model = ExamAttempt::class;

    public function definition(): array
    {
        $status = $this->faker->randomElement(['in_progress', 'submitted', 'expired']);
        $started = $this->faker->dateTimeBetween('-2 days', 'now');

        return [
            'user_id' => User::inRandomOrder()->first()->id,
            'package_id' => Package::inRandomOrder()->first()->id,
            'status' => $status,
            'started_at' => $started,
            'paused_at' => $status === 'in_progress'
                ? $this->faker->optional()->dateTimeBetween($started, 'now')
                : null,
            'submitted_at' => $status === 'submitted'
                ? $this->faker->dateTimeBetween($started, 'now')
                : null,
            'total_time_spent' => $this->faker->numberBetween(0, 3600),
            'total_points' => $this->faker->numberBetween(0, 100),

            'score' => $status === 'submitted'
                ? $this->faker->randomFloat(2, 0, 100)
                : null,

            'percentage' => $status === 'submitted'
                ? $this->faker->randomFloat(2, 0, 100)
                : null,

            'passed' => $status === 'submitted'
                ? $this->faker->boolean()
                : null,

            'marked_questions' => $this->faker->optional()->randomElements(
                range(1, 50),
                rand(0, 5)
            ),

            'answered_questions' => $status === 'submitted'
                ? $this->faker->randomElements(
                    range(1, 50),
                    rand(5, 20)
                )
                : null,

            'failed_questions' => $status === 'submitted'
                ? $this->faker->randomElements(
                    range(1, 50),
                    rand(0, 5)
                )
                : null,

            'questions' => $status !== 'expired'
                ? collect(range(1, rand(5, 15)))->map(function ($i) {
                    return [
                        'id' => $i,
                        'question_text' => "Question {$i} text",
                        'type' => 'calculation',
                        'points' => 1,
                        'answers' => ['Answer ' . $i],
                        'user_answer' => null,
                        'status' => 'unanswered',
                    ];
                })->toArray()
                : null,
        ];
    }
}
