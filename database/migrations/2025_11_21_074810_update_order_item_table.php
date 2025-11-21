<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales_order_items', function (Blueprint $table) {
            // Snapshot the cost price (buying price) at the moment of sale
            // Placing it after quantity for logical ordering
            $table->decimal('cost_price', 15, 2)->after('quantity')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('sales_order_items', function (Blueprint $table) {
            $table->dropColumn('cost_price');
        });
    }
};
