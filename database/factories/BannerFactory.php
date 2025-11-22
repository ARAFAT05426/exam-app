<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Banner>
 */
class BannerFactory extends Factory
{
    public function definition(): array
    {
        // LMS-relevant content
        $content = "
            <h2>" . $this->faker->randomElement(['New Course Available', 'Limited Time Offer', 'Advance Your Career']) . "</h2>
            <h3>" . $this->faker->randomElement(['Web Development Bootcamp', 'Data Science Fundamentals', 'Digital Marketing Mastery']) . "</h3>
            <p>" . $this->faker->randomElement([
            'Join thousands of students learning online',
            'Get certified in just 8 weeks',
            'Learn from industry experts',
            'Start your learning journey today'
        ]) . "</p>
        ";

        return [
            'bg_image'    => 'https://placehold.co/1920x600?text=' . urlencode($this->faker->randomElement(['Course', 'Learning', 'Education'])),
            'content'     => $content,
            'button_text' => $this->faker->randomElement(['Enroll Now', 'View Course', 'Start Learning', 'Get Started', null]),
            'link'        => $this->faker->optional(0.7)->url(),
            'status'      => 'active',
            'sort_order'  => $this->faker->numberBetween(0, 100),
        ];
    }

    public function active(): Factory
    {
        return $this->state(fn() => ['status' => 'active']);
    }

    public function draft(): Factory
    {
        return $this->state(fn() => ['status' => 'draft']);
    }

    public function coursePromo(): Factory
    {
        return $this->state(function () {
            $courseName = $this->faker->randomElement(['JavaScript', 'Python', 'React', 'Node.js', 'Machine Learning']);
            return [
                'content' => "
                    <h2>Master {$courseName}</h2>
                    <h3>Complete Course from Beginner to Advanced</h3>
                    <p>Build real projects and get job-ready with our comprehensive {$courseName} course.</p>
                ",
                'button_text' => 'Enroll Now',
                'bg_image' => "https://placehold.co/1920x600?text={$courseName}",
            ];
        });
    }

    public function certification(): Factory
    {
        return $this->state(fn() => [
            'content' => "
                <h2>Get Certified</h2>
                <h3>Professional Certification Program</h3>
                <p>Earn industry-recognized certificates and boost your career prospects.</p>
            ",
            'button_text' => 'Learn More',
        ]);
    }
}
