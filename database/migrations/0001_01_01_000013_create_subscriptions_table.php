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
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();

            // Relations
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('package_id')->constrained()->onDelete('cascade');

            // Core info
            $table->string('status', 30)
                ->default('active')
                ->comment('pending, active, trialing, canceled, expired, past_due');

            $table->decimal('price', 10, 2)->unsigned();
            $table->string('billing_interval', 20)
                ->default('one_time')
                ->comment('one_time, monthly, yearly, lifetime')
                ->index();

            // Payment info
            $table->string('payment_id')->nullable()->comment('Gateway transaction ID');
            $table->string('payment_method')->nullable()->comment('Bkash, Nagad, Stripe, Paypal');
            $table->json('invoice_data')->nullable()->comment('Full invoice JSON snapshot');

            // Metadata
            $table->string('notes', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
    }
};

// // Date tracking
// $table->timestamp('starts_at')->nullable();
// $table->timestamp('ends_at')->nullable();
