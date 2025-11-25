<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tableNames = config('permission.table_names');
        $columnNames = config('permission.column_names');
        $teamForeignKey = $columnNames['team_foreign_key'] ?? 'company_id';

        Schema::disableForeignKeyConstraints();

        // 1. Add company_id to 'roles' table
        if (Schema::hasTable($tableNames['roles']) && !Schema::hasColumn($tableNames['roles'], $teamForeignKey)) {
            Schema::table($tableNames['roles'], function (Blueprint $table) use ($teamForeignKey) {
                $table->unsignedBigInteger($teamForeignKey)->nullable()->after('id');
                $table->index($teamForeignKey, 'roles_team_foreign_key_index');

                // Optional: Delete existing global roles or assign them to default company if needed
                // For now, we make it nullable to prevent crashing existing data
            });
        }

        // 2. Add company_id to 'model_has_roles' (User <-> Role Pivot)
        if (Schema::hasTable($tableNames['model_has_roles']) && !Schema::hasColumn($tableNames['model_has_roles'], $teamForeignKey)) {
            Schema::table($tableNames['model_has_roles'], function (Blueprint $table) use ($teamForeignKey) {
                $table->unsignedBigInteger($teamForeignKey)->default(1)->after('model_id'); // Default to ID 1 (Head Office) to fix existing assignments
                $table->index($teamForeignKey, 'model_has_roles_team_foreign_key_index');

                // Drop old primary key that didn't include team/company
                $table->dropPrimary();
                // Create new composite primary key including company_id
                $table->primary(
                    [config('permission.column_names.role_pivot_key') ?? 'role_id', 'model_id', 'model_type', $teamForeignKey],
                    'model_has_roles_role_model_type_primary'
                );
            });
        }

        // 3. Add company_id to 'model_has_permissions'
        if (Schema::hasTable($tableNames['model_has_permissions']) && !Schema::hasColumn($tableNames['model_has_permissions'], $teamForeignKey)) {
            Schema::table($tableNames['model_has_permissions'], function (Blueprint $table) use ($teamForeignKey) {
                $table->unsignedBigInteger($teamForeignKey)->default(1)->after('model_id');
                $table->index($teamForeignKey, 'model_has_permissions_team_foreign_key_index');

                $table->dropPrimary();
                $table->primary(
                    [config('permission.column_names.permission_pivot_key') ?? 'permission_id', 'model_id', 'model_type', $teamForeignKey],
                    'model_has_permissions_permission_model_type_primary'
                );
            });
        }

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        // Reverting this is risky in production, providing basic drop logic
        $tableNames = config('permission.table_names');
        $teamForeignKey = 'company_id';

        Schema::table($tableNames['roles'], function (Blueprint $table) use ($teamForeignKey) {
            $table->dropColumn($teamForeignKey);
        });

        // Note: Dropping columns from pivot tables with composite keys requires recreating the keys.
    }
};
