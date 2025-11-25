<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        // 1. Chart of Accounts (COA)
        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();

            // Hierarchy
            $table->foreignId('parent_id')->nullable()->constrained('accounts')->nullOnDelete();

            // Details
            $table->string('code')->index(); // e.g. 1000, 1100
            $table->string('name');
            $table->string('type')->index(); // Asset, Liability, etc.

            // System flags
            $table->boolean('is_system')->default(false)->comment('Cannot be deleted by user');
            $table->decimal('balance', 15, 2)->default(0)->comment('Cached balance');

            $table->timestamps();

            // Unique code per company
            $table->unique(['company_id', 'code']);
        });

        // 2. Journal Entries (The Header)
        Schema::create('journal_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();

            $table->string('reference_number'); // e.g. JE-20250224-001
            $table->date('date');
            $table->text('description')->nullable();

            // Polymorphic relation to link with SalesOrder, PurchaseOrder, etc.
            $table->nullableMorphs('reference');

            $table->decimal('total_amount', 15, 2)->default(0);
            $table->timestamps();

            $table->unique(['company_id', 'reference_number']);
        });

        // 3. Journal Entry Items (The Debits and Credits)
        Schema::create('journal_entry_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('journal_entry_id')->constrained()->cascadeOnDelete();
            $table->foreignId('account_id')->constrained()->restrictOnDelete(); // Prevent deleting account if it has transactions

            $table->decimal('debit', 15, 2)->default(0);
            $table->decimal('credit', 15, 2)->default(0);

            $table->timestamps();
        });

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('journal_entry_items');
        Schema::dropIfExists('journal_entries');
        Schema::dropIfExists('accounts');
        Schema::enableForeignKeyConstraints();
    }
};
