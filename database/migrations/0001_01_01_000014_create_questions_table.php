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
        Schema::create('questions', function (Blueprint $table) {
            $table->id();

            // Relationships
            $table->foreignId('package_id')->constrained()->onDelete('cascade');

            // Question Configuration
            $table->unsignedInteger('order')->default(0);
            $table->unsignedInteger('points')->default(1);
            $table->unsignedInteger('estimated_time')->nullable()->comment('Seconds');

            // Question Content
            $table->longText('question_text');
            $table->longText('context')->nullable();
            $table->longText('instructions')->nullable();

            // Question Type & Options
            $table->string('type', 20)->default('text')->index();

            $table->json('options')->nullable()->comment('["value"] for multiple choice');

            // Answers & Help
            $table->json('answers')->comment('Array of acceptable answers');
            $table->longText('calculation')->nullable()->comment('Model solution steps');
            $table->longText('hint')->nullable();
            $table->longText('explanation')->nullable();

            // Meta
            $table->string('difficulty', 20)->default('medium')->index();
            $table->string('status', 20)->default('active')->index();

            $table->timestamps();

            // Ensure proper ordering within package
            $table->unique(['package_id', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
