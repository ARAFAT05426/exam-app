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
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('type', 50)->default('hero') // hero, special_offer, announcement, etc.
                ->index();
            $table->string('bg_image'); // main background image
            $table->string('heading')->nullable();
            $table->string('sub_heading')->nullable();
            $table->text('description')->nullable();
            $table->string('button_text', 50)->nullable();
            $table->string('link')->nullable();
            $table->enum('status', ['draft', 'active', 'archived'])->default('active')->index();
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->dateTime('start_date')->nullable();
            $table->dateTime('end_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
