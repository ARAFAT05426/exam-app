<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Coupon>
 */
class CouponFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['percentage', 'fixed'];
        $statuses = ['active', 'inactive'];

        $type = $this->faker->randomElement($types);
        $value = $type === 'percentage' ? $this->faker->numberBetween(5, 50) : $this->faker->randomFloat(2, 5, 100);

        return [
            'code' => strtoupper($this->faker->unique()->bothify('??##??')),
            'type' => $type,
            'value' => $value,
            'min_purchase' => $this->faker->optional()->randomFloat(2, 20, 500),
            'usage_limit' => $this->faker->optional()->numberBetween(10, 1000),
            'used_count' => $this->faker->numberBetween(0, 5),
            'expires_at' => $this->faker->optional()->dateTimeBetween('now', '+1 year'),
            'status' => $this->faker->randomElement($statuses),
        ];
    }
}
