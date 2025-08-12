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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->comment('Unique coupon code');
            $table->enum('type', ['percentage', 'fixed'])->default('fixed')->comment('Discount type');
            $table->decimal('value', 10, 2)->comment('Discount value');
            $table->decimal('min_purchase', 10, 2)->nullable()->comment('Minimum order amount for coupon to apply');
            $table->unsignedInteger('usage_limit')->nullable()->comment('Max times coupon can be used');
            $table->unsignedInteger('used_count')->default(0)->comment('Times coupon has been used');
            $table->dateTime('expires_at')->nullable()->comment('Coupon expiration date/time');
            $table->enum('status', ['active', 'inactive'])->default('active')->comment('Coupon status');
            $table->timestamps();

            $table->index('code');
            $table->index('expires_at');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
