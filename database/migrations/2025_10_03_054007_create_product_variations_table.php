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
        Schema::create('product_variations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('sku')->unique()->nullable();
            $table->string('barcode')->nullable();
            
            // Pricing
            $table->decimal('price', 10, 2)->nullable();
            $table->decimal('compare_at_price', 10, 2)->nullable();
            $table->decimal('cost_per_item', 10, 2)->nullable();
            
            // Inventory
            $table->integer('quantity')->default(0);
            $table->string('track_inventory')->default('product'); // product, variant, none
            $table->boolean('allow_backorder')->default(false);
            
            // Shipping
            $table->decimal('weight', 10, 2)->nullable();
            $table->string('weight_unit', 10)->default('kg');
            $table->decimal('length', 10, 2)->nullable();
            $table->decimal('width', 10, 2)->nullable();
            $table->decimal('height', 10, 2)->nullable();
            $table->string('dimension_unit', 10)->default('cm');
            
            // Media
            $table->string('image')->nullable();
            $table->json('additional_images')->nullable();
            
            // Status
            $table->boolean('is_visible')->default(true);
            $table->boolean('is_digital')->default(false);
            $table->boolean('is_active')->default(true);
            
            // Variation options (e.g., Color: Red, Size: Large)
            $table->json('options')->nullable();
            
            // Additional data
            $table->json('custom_fields')->nullable();
            $table->text('notes')->nullable();
            
            // SEO
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            
            // Timestamps
            $table->timestamps();
            $table->softDeletes();
            
            // Indexes
            $table->index('product_id');
            $table->index('sku');
            $table->index('barcode');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variations');
    }
};
