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
            $table->foreignId('package_id')->nullable()->constrained()->onDelete('set null');

            // Question Identity
            $table->string('title')->nullable()->comment('Optional question title for reference');
            $table->string('slug')->unique()->comment('Unique identifier for question');
            $table->integer('points')->default(1)->comment('Points awarded for correct answer');
            $table->integer('order')->default(1);


            // Question Content
            $table->integer('estimated_time')->nullable()->comment('Estimated time in seconds');
            $table->longText('question_text')->comment('Main question text/prompt');
            $table->longText('context')->nullable()->comment('Additional context, scenario, or story');
            $table->longText('instructions')->nullable()->comment('Specific instructions for this question');

            // Question Type & Options text , multiple_choice, checkbox, fill_in_the_blank
            $table->string('type', 50)->default('calculation')->index();

            $table->json('options')->nullable()->comment('For multiple choice: [{value, label}]');

            // Answer Configuration
            $table->longText('calculation')->nullable()->comment('Model calculation steps (line by line)');
            $table->json('answers')->nullable()->comment('The correct final answer & Acceptable variations of the answer');

            // Difficulty & Categorization
            $table->string('difficulty', 25)->nullable()->default('medium');

            // Hints & Help
            $table->longText('hint')->nullable()->comment('Hint text for students (shown on request)');
            $table->longText('explanation')->nullable()->comment('Detailed explanation shown after submission');

            // Metadata & Status
            $table->string('status', 20)->default('active')->index();

            // Ensure unique question numbers per exam
            $table->timestamps();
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
