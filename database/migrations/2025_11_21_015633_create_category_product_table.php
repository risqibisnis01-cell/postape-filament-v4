<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Disable FK checks to prevent order issues during migration
        Schema::disableForeignKeyConstraints();

        // 1. Categories Table
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('color')->nullable()->comment('Hex code for POS UI buttons');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Products Table
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            // Explicitly define relationship
            $table->foreignId('category_id')
                ->nullable() // Optional: allows products without category initially if needed
                ->constrained('categories')
                ->nullOnDelete();

            // Basic Info
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('barcode')->nullable()->unique()->index(); // fast lookup for scanners
            $table->string('sku')->unique()->index();

            // Pricing & Inventory
            $table->decimal('cost_price', 10, 2)->default(0);
            $table->decimal('selling_price', 10, 2)->default(0);
            $table->integer('stock_quantity')->default(0);
            $table->integer('security_stock')->default(10)->comment('Alert limit');

            // Media & Meta
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false); // For quick access in POS

            $table->timestamps();
        });

        // Re-enable FK checks
        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
        Schema::enableForeignKeyConstraints();
    }
};
