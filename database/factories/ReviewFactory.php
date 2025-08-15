<?php

namespace Database\Factories;

use App\Models\Review;
use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    protected $model = Review::class;

    public function definition(): array
    {
        $hasUser = $this->faker->boolean(70); // 70% chance review has a user

        return [
            'user_id'     => $hasUser ? User::factory() : null,
            'product_id'  => Product::factory(),
            'first_name'  => $this->faker->firstName(),
            'last_name'   => $this->faker->lastName(),
            'email'       => $hasUser ? null : $this->faker->safeEmail(),
            'rating'      => $this->faker->numberBetween(1, 5),
            'comment'     => $this->faker->paragraph(),
            'status'      => $this->faker->randomElement(['pending', 'approved', 'rejected']),
            'ip_address'  => $this->faker->ipv4(),
        ];
    }
}
