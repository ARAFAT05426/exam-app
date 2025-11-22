<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Review;

class ReviewFactory extends Factory
{
    protected $model = Review::class;

    public function definition(): array
    {
        $user = $this->faker->boolean(70); // 70% chance review has a user

        return [
            'first_name'  => $this->faker->firstName(),
            'last_name'   => $this->faker->lastName(),
            'email'       => $user ? null : $this->faker->safeEmail(),
            'rating'      => $this->faker->numberBetween(4, 5),
            'comment'     => $this->faker->paragraph(10),
            'status'      => $this->faker->randomElement(['pending', 'approved', 'rejected']),
            'ip_address'  => $this->faker->ipv4(),
        ];
    }
}
