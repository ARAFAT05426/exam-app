<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PaymentGateway>
 */
class PaymentGatewayFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'provider' => 'gateways',

            // PayPal Credentials
            'paypal_sandbox_client_id'     => $this->faker->sha256(),
            'paypal_sandbox_client_secret' => $this->faker->sha256(),
            'paypal_live_client_id'        => $this->faker->sha256(),
            'paypal_live_client_secret'    => $this->faker->sha256(),
            'paypal_mode'                  => 'sandbox',

            // Stripe Credentials
            'stripe_sandbox_publishable_key' => 'pk_test_' . $this->faker->sha256(),
            'stripe_sandbox_secret_key'      => 'sk_test_' . $this->faker->sha256(),
            'stripe_live_publishable_key'    => 'pk_live_' . $this->faker->sha256(),
            'stripe_live_secret_key'         => 'sk_live_' . $this->faker->sha256(),
            'stripe_mode'                    => 'sandbox',
        ];
    }
}
