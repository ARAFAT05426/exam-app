<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->id();

            // paypal, stripe, sslcommerz, etc.
            $table->string('provider')->unique();

            /*
            |--------------------------------------------------------------------------
            | PayPal Credentials
            |--------------------------------------------------------------------------
            */
            $table->string('paypal_sandbox_client_id')->nullable();
            $table->string('paypal_sandbox_client_secret')->nullable();

            $table->string('paypal_live_client_id')->nullable();
            $table->string('paypal_live_client_secret')->nullable();

            // paypal mode (sandbox / live)
            $table->string('paypal_mode', 20)->default('sandbox');

            /*
            |--------------------------------------------------------------------------
            | Stripe Credentials
            |--------------------------------------------------------------------------
            */
            $table->string('stripe_sandbox_publishable_key')->nullable();
            $table->string('stripe_sandbox_secret_key')->nullable();

            $table->string('stripe_live_publishable_key')->nullable();
            $table->string('stripe_live_secret_key')->nullable();

            // stripe mode (sandbox / live)
            $table->string('stripe_mode', 20)->default('sandbox');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_gateways');
    }
};
