<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        // 1. Customers Table (B2B Clients)
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable()->unique();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('tax_number')->nullable()->comment('VAT/Tax ID for B2B');
            $table->timestamps();
        });

        // 2. Sales Orders Table (Header)
        Schema::create('sales_orders', function (Blueprint $table) {
            $table->id();

            $table->string('reference_number')->unique()->index(); // e.g., SO-20250224-001

            $table->foreignId('customer_id')
                ->constrained('customers')
                ->restrictOnDelete(); // Prevent deleting a customer who has orders

            $table->date('order_date');

            // Enums stored as strings
            $table->string('status')->default('draft')->index(); // draft, confirmed, processing, completed, cancelled
            $table->string('payment_status')->default('pending')->index(); // pending, paid

            // Financials
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2)->default(0);

            $table->text('note')->nullable();
            $table->timestamps();
        });

        // 3. Sales Order Items Table (Details)
        Schema::create('sales_order_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('sales_order_id')
                ->constrained('sales_orders')
                ->cascadeOnDelete(); // Delete items if order is deleted (only possible if draft)

            $table->foreignId('product_id')
                ->constrained('products')
                ->restrictOnDelete(); // Prevent deleting products that have been sold

            $table->integer('quantity');

            // Price Snapshot (Crucial for historical accuracy)
            $table->decimal('unit_price', 15, 2);
            $table->decimal('total_price', 15, 2); // quantity * unit_price

            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('sales_order_items');
        Schema::dropIfExists('sales_orders');
        Schema::dropIfExists('customers');
        Schema::enableForeignKeyConstraints();
    }
};
