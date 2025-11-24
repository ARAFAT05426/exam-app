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
        Schema::create('user_answers', function (Blueprint $table) {
            $table->id();

            // Relationships
            $table->foreignId('exam_attempt_id')->constrained()->onDelete('cascade');
            $table->foreignId('question_id')->constrained()->onDelete('cascade');

            // User Response
            $table->text('answer')->nullable(); // User's answer
            $table->text('calculation')->nullable(); // User's calculation steps
            $table->boolean('correct')->nullable();
            $table->decimal('points_earned', 5, 2)->default(0);

            // Timing
            $table->integer('time_spent')->nullable(); // Time in seconds

            // Status
            $table->boolean('marked')->default(false);

            // Timestamps
            $table->timestamps();

            // Ensure one answer per question per attempt
            $table->unique(['exam_attempt_id', 'question_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_answers');
    }
};
