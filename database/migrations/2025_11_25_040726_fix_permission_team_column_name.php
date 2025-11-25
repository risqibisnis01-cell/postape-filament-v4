<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Fix 'model_has_roles' table
        Schema::table('model_has_roles', function (Blueprint $table) {
            // 1. Rename team_id to company_id if it exists (Alignment)
            if (Schema::hasColumn('model_has_roles', 'team_id') && !Schema::hasColumn('model_has_roles', 'company_id')) {
                $table->renameColumn('team_id', 'company_id');
            }

            // 2. Ensure it has a default value (Safety net against Error 1364)
            // We default to 1 (Head Office) so inserts don't fail if context is missing
            if (Schema::hasColumn('model_has_roles', 'company_id')) {
                $table->unsignedBigInteger('company_id')->default(1)->change();
            }
        });

        // Fix 'model_has_permissions' table
        Schema::table('model_has_permissions', function (Blueprint $table) {
            if (Schema::hasColumn('model_has_permissions', 'team_id') && !Schema::hasColumn('model_has_permissions', 'company_id')) {
                $table->renameColumn('team_id', 'company_id');
            }

            if (Schema::hasColumn('model_has_permissions', 'company_id')) {
                $table->unsignedBigInteger('company_id')->default(1)->change();
            }
        });

        // Fix 'roles' table if needed
        Schema::table('roles', function (Blueprint $table) {
            if (Schema::hasColumn('roles', 'team_id') && !Schema::hasColumn('roles', 'company_id')) {
                $table->renameColumn('team_id', 'company_id');
            }
        });
    }

    public function down(): void
    {
        // No reversal intended for this fix
    }
};
