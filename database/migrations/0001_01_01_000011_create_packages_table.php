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
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            // Relationships
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');

            // Basic Information
            $table->string('name');
            $table->string('slug')->unique(); // For clean URLs
            $table->text('description')->nullable();
            $table->longText('instructions')->nullable()->comment('Instructions shown to the user right before the exam starts');
            $table->json('features')->nullable(); // Perfect for storing lists of features
            $table->decimal('passing_score', 5, 2)->nullable()->comment('Score required to pass (e.g., 70.00 for 70%). Null for no pass/fail.');
            $table->unsignedInteger('duration')->nullable()->comment('Duration of the exam in minutes. Null for no time limit.');

            // Pricing
            $table->decimal('price', 10, 2)->unsigned()->default(0.00);
            $table->string('billing_interval', 20)->default('one_time')->index();

            // Sorting & Status
            $table->unsignedBigInteger('order')->default(0);
            $table->string('status', 20)->default('active')->index();

            // Timestamps and Soft Deletes
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};

// // SEO: Core
// $table->string('meta_title')->nullable();
// $table->text('meta_description')->nullable();
// $table->text('meta_keywords')->nullable();
// $table->string('canonical_url')->nullable();
// $table->string('meta_robots')->nullable()->default('index,follow')
//     ->comment('Options: index,follow | noindex,nofollow');

// // SEO: Open Graph
// $table->string('og_type')->nullable()->default('website');
// $table->string('og_title')->nullable();
// $table->text('og_description')->nullable();
// $table->string('og_image')->nullable();

// // SEO: Twitter
// $table->string('twitter_card')->nullable()->default('summary_large_image');
// $table->string('twitter_title')->nullable();
// $table->text('twitter_description')->nullable();
// $table->string('twitter_image')->nullable();

// // Scripts / Tracking
// $table->longText('head_scripts')->nullable()->comment('Custom scripts before </head>');
// $table->longText('body_scripts')->nullable()->comment('Custom scripts before </body>');
