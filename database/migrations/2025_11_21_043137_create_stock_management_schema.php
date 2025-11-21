<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        // --- Module 1: Stock Transactions (In/Out) ---

        // 1. Header Table
        Schema::create('stock_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number')->unique()->index(); // e.g., TRX-20250224-001
            $table->string('type')->index(); // IN, OUT
            $table->string('status')->default('draft')->index(); // draft, processed
            $table->date('transaction_date');
            $table->text('note')->nullable();

            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });

        // 2. Items Table
        Schema::create('stock_transaction_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('stock_transaction_id')
                ->constrained('stock_transactions')
                ->cascadeOnDelete(); // Delete items if header is deleted

            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete(); // If product deleted, remove from transaction history (or use soft deletes on product)

            $table->integer('quantity'); // Always positive, logic handled by header Type
            $table->timestamps();
        });

        // --- Module 2: Stock Opname (Reconciliation) ---

        // 3. Opname Header
        Schema::create('stock_opnames', function (Blueprint $table) {
            $table->id();
            $table->string('reference_number')->unique()->index(); // e.g., OPN-20250224-001
            $table->string('status')->default('draft')->index(); // draft, processed
            $table->date('opname_date');
            $table->text('note')->nullable();

            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });

        // 4. Opname Items
        Schema::create('stock_opname_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('stock_opname_id')
                ->constrained('stock_opnames')
                ->cascadeOnDelete();

            $table->foreignId('product_id')
                ->constrained('products')
                ->cascadeOnDelete();

            $table->integer('system_stock'); // Snapshot of stock at moment of creation
            $table->integer('physical_stock'); // Actual count by user
            $table->integer('difference'); // Calculated: physical - system

            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('stock_opname_items');
        Schema::dropIfExists('stock_opnames');
        Schema::dropIfExists('stock_transaction_items');
        Schema::dropIfExists('stock_transactions');
        Schema::enableForeignKeyConstraints();
    }
};
