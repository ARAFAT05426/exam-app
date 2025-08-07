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
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('bg_image'); // primary required field
            $table->string('heading')->nullable(); // now optional
            $table->string('sub_heading')->nullable();
            $table->text('description')->nullable();
            $table->string('button_text', 50)->nullable();
            $table->string('link')->nullable();
            $table->string('status', 20)->default('active');
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
