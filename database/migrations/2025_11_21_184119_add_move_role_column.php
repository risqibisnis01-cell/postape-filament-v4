<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        // 1. Remove role from positions
        Schema::table('positions', function (Blueprint $table) {
            if (Schema::hasColumn('positions', 'role_id')) {
                $table->dropForeign(['role_id']);
                $table->dropColumn('role_id');
            }
        });

        // 2. Add role to employees
        Schema::table('employees', function (Blueprint $table) {
            if (!Schema::hasColumn('employees', 'role_id')) {
                $table->foreignId('role_id')
                    ->nullable()
                    ->after('position_id') // Place it near other job details
                    ->constrained('roles')
                    ->nullOnDelete();
            }
        });

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        // Reversal logic provided for safety
        Schema::disableForeignKeyConstraints();

        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
        });

        Schema::table('positions', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->constrained('roles')->nullOnDelete();
        });

        Schema::enableForeignKeyConstraints();
    }
};
