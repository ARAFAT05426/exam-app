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
        Schema::create('exam_attempts', function (Blueprint $table) {
            $table->id();

            // Relationships
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('package_id')->constrained()->onDelete('cascade');

            // Attempt Information
            $table->string('status')->default('in_progress'); // in_progress, submitted, expired
            $table->timestamp('started_at')->nullable();
            $table->timestamp('paused_at')->nullable();
            $table->unsignedInteger('total_points')->default(0);
            $table->timestamp('submitted_at')->nullable();
            $table->decimal('total_time_spent', 10, 6)->default(0);

            // Scoring
            $table->decimal('score', 5, 2)->nullable();
            $table->decimal('percentage', 5, 2)->nullable();
            $table->boolean('passed')->nullable();

            // Store all questions with user answers
            $table->json('questions')->nullable()->comment('All questions of this exam attempt, including user answers');

            // Track navigation and statuses
            $table->json('answered_questions')->nullable()->comment('IDs of questions answered');
            $table->json('failed_questions')->nullable()->comment('IDs of questions failed');
            $table->json('marked_questions')->nullable()->comment('IDs of questions marked for review');

            // Timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_attempts');
    }
};
