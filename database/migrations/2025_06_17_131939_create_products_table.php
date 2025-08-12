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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_category_id')->nullable()->constrained('product_categories')->nullOnDelete();
            $table->foreignId('product_brand_id')->nullable()->constrained('product_brands')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('series')->nullable();
            $table->string('sku')->unique()->nullable();
            $table->text('short_description')->nullable();
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('discount', 10, 2)->default(0.00);
            $table->enum('discount_type', ['flat', 'percent'])->default('flat');
            $table->unsignedInteger('stock')->default(0);
            $table->string('image')->nullable();
            $table->json('gallery_images')->nullable();
            $table->enum('status', ['active', 'draft', 'out_of_stock'])->default('active');
            $table->enum('highlight', ['featured', 'new', 'bestseller'])->default('new');
            $table->unsignedInteger('views')->default(0);
            $table->unsignedInteger('sales')->default(0);
            $table->decimal('weight', 8, 2)->nullable();
            $table->decimal('length', 8, 2)->nullable();
            $table->decimal('width', 8, 2)->nullable();
            $table->decimal('height', 8, 2)->nullable();
            // Product Attributes
            $table->json('attributes')->nullable();
            $table->json('options')->nullable();
            $table->json('variations')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
