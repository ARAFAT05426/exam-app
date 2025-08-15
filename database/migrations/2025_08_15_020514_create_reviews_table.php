<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->nullable();
            $table->unsignedTinyInteger('rating');
            $table->text('comment');
            $table->string('status', 50)->default('pending');
            $table->string('ip_address', 45)->nullable(); // New field
            $table->timestamps();

            $table->unique(['user_id', 'product_id']); // Prevent duplicate reviews for registered users
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
