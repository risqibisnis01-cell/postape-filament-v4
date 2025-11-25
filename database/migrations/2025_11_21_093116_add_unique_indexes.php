<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        // 1. Fix Categories
        Schema::table('categories', function (Blueprint $table) {
            // Drop global unique
            $table->dropUnique(['slug']);
            // Add composite unique (Slug is unique ONLY within a company)
            $table->unique(['company_id', 'slug']);
        });

        // 2. Fix Products
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropUnique(['sku']);
            $table->dropUnique(['barcode']);

            $table->unique(['company_id', 'slug']);
            $table->unique(['company_id', 'sku']);
            $table->unique(['company_id', 'barcode']);
        });

        // 3. Fix Customers
        Schema::table('customers', function (Blueprint $table) {
            $table->dropUnique(['email']);
            $table->unique(['company_id', 'email']);
        });

        // 4. Fix Transaction References (Optional but recommended)
        // Note: Depending on your previous migrations, you might need to check index names manually
        // stock_transactions, stock_opnames, sales_orders usually have unique reference_numbers.

        $tablesWithRefs = ['sales_orders', 'stock_transactions', 'stock_opnames'];
        foreach ($tablesWithRefs as $table) {
            if (Schema::hasTable($table)) {
                Schema::table($table, function (Blueprint $table) {
                    $table->dropUnique(['reference_number']);
                    $table->unique(['company_id', 'reference_number']);
                });
            }
        }

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        // Reverting is complex because data might now contain duplicates across companies.
        // We generally don't revert tenancy migrations in production.
    }
};
