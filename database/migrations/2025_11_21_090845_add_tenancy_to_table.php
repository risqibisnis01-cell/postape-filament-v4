<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    // List of all tables that need to be multi-tenant
    protected array $tables = [
        'categories',
        'products',
        'customers',
        'stock_transactions',
        'stock_opnames',
        'sales_orders',
    ];

    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        // 1. Create a Default Company if none exists (To save existing data)
        $defaultCompanyId = DB::table('companies')->first()?->id;

        if (! $defaultCompanyId) {
            $defaultCompanyId = DB::table('companies')->insertGetId([
                'name' => 'Head Office',
                'slug' => 'head-office',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Also assign all existing users to this company so they don't get locked out
            $users = DB::table('users')->get();
            foreach ($users as $user) {
                DB::table('company_user')->insert([
                    'company_id' => $defaultCompanyId,
                    'user_id' => $user->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // 2. Update all tables
        foreach ($this->tables as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($defaultCompanyId, $tableName) {
                    // A. Add column as Nullable first
                    if (! Schema::hasColumn($tableName, 'company_id')) {
                        $table->foreignId('company_id')
                            ->nullable()
                            ->after('id')
                            ->constrained('companies')
                            ->cascadeOnDelete();
                    }
                });

                // B. Assign existing data to Default Company
                DB::table($tableName)
                    ->whereNull('company_id')
                    ->update(['company_id' => $defaultCompanyId]);

                // C. Make column required (Not Null) now that data is fixed
                Schema::table($tableName, function (Blueprint $table) {
                    $table->foreignId('company_id')->nullable(false)->change();
                });
            }
        }

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        foreach ($this->tables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'company_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropForeign(['company_id']);
                    $table->dropColumn('company_id');
                });
            }
        }

        Schema::enableForeignKeyConstraints();
    }
};
