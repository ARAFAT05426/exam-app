<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();

            // Basic page info
            $table->string('name'); // e.g., "Homepage"
            $table->string('slug')->unique();
            $table->boolean('protected')->default(false);

            // Content fields
            $table->longText('content')->nullable();
            $table->longText('secondary_content')->nullable();

            // SEO: Core
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->string('canonical_url')->nullable();
            $table->string('meta_robots')->nullable()->default('index,follow')
                ->comment('Options: index,follow | noindex,nofollow');

            // SEO: Open Graph
            $table->string('og_type')->nullable()->default('website');
            $table->string('og_title')->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image')->nullable();

            // SEO: Twitter
            $table->string('twitter_card')->nullable()->default('summary_large_image');
            $table->string('twitter_title')->nullable();
            $table->text('twitter_description')->nullable();
            $table->string('twitter_image')->nullable();

            // Scripts / Tracking
            $table->longText('head_scripts')->nullable()->comment('Custom scripts before </head>');
            $table->longText('body_scripts')->nullable()->comment('Custom scripts before </body>');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
