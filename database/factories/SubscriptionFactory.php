<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Package;
use App\Models\User;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subscription>
 */
class SubscriptionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Relations
            'user_id' => User::inRandomOrder()->first()->id,
            'package_id' =>  Package::inRandomOrder()->first()->id, // Assumes you have a Package model and factory

            // Core info
            'status' => fake()->randomElement(['pending', 'active', 'trialing', 'canceled', 'expired', 'past_due']),
            'price' => fake()->randomFloat(2, 9.99, 299.99), // Generates a price between 9.99 and 299.99
            'billing_interval' => fake()->randomElement(['one_time', 'monthly', 'yearly', 'lifetime']),

            // Payment info
            'payment_id' => fake()->optional(0.8, null)->regexify('[A-Z0-9]{16}'), // 80% chance of being null
            'payment_method' => fake()->optional()->randomElement(['Stripe', 'Paypal', 'Bkash', 'Nagad']),
            'invoice_data' => [
                'id' => fake()->uuid(),
                'status' => 'paid',
                'date' => fake()->dateTimeBetween('-1 year', 'now')->format('Y-m-d H:i:s'),
                'total' => fake()->randomFloat(2, 10, 200),
            ],

            // Metadata
            'notes' => fake()->optional()->sentence(6),
        ];
    }
}
