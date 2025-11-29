<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentGateway;

class PaymentGatewaysSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PaymentGateway::updateOrCreate(
            // Use a unique identifier for our single settings record.
            ['provider' => 'gateways'],
            [
                // PayPal Credentials
                'paypal_sandbox_client_id'     => env('PAYPAL_SANDBOX_CLIENT_ID', 'paypal_sandbox_dummy_id'),
                'paypal_sandbox_client_secret' => env('PAYPAL_SANDBOX_CLIENT_SECRET', 'paypal_sandbox_dummy_secret'),
                'paypal_live_client_id'        => env('PAYPAL_LIVE_CLIENT_ID'),
                'paypal_live_client_secret'    => env('PAYPAL_LIVE_CLIENT_SECRET'),
                'paypal_mode'                  => env('PAYPAL_MODE', 'sandbox'),

                // Stripe Credentials
                'stripe_sandbox_publishable_key' => env('STRIPE_TEST_PUBLISHABLE_KEY', 'pk_test_dummy_key'),
                'stripe_sandbox_secret_key'      => env('STRIPE_TEST_SECRET_KEY', 'sk_test_dummy_key'),
                'stripe_live_publishable_key'    => env('STRIPE_LIVE_PUBLISHABLE_KEY'),
                'stripe_live_secret_key'         => env('STRIPE_LIVE_SECRET_KEY'),
                'stripe_mode'                    => env('STRIPE_MODE', 'sandbox'),
            ]
        );
    }
}
