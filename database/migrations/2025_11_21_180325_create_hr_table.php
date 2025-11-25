<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        // 1. Departments
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('code')->nullable();
            $table->timestamps();

            // Scoped unique
            $table->unique(['company_id', 'code']);
        });

        // 2. Positions (Job Titles)
        Schema::create('positions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();

            $table->string('name');
            $table->integer('level')->default(1)->comment('1=Staff, 10=Director');

            // RBAC Integration: Link this job title to a System Role
            // Note: We assume the 'roles' table exists from Spatie Permission
            // If Spatie isn't installed yet, remove the ->constrained() part temporarily
            $table->foreignId('role_id')->nullable()->constrained('roles')->nullOnDelete();

            $table->timestamps();
        });

        // 3. Employees (User Profiles per Company)
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();

            // Link to the Login Account
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Job Details
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('position_id')->nullable()->constrained()->nullOnDelete();

            // Identity
            $table->string('nik')->comment('Employee ID Number');
            $table->date('join_date')->nullable();
            $table->string('status')->default('active'); // active, resigned, terminated
            $table->text('address')->nullable();
            $table->string('phone')->nullable();

            $table->timestamps();

            // One user profile per company
            $table->unique(['company_id', 'user_id']);
            // Employee ID unique per company
            $table->unique(['company_id', 'nik']);
        });

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('employees');
        Schema::dropIfExists('positions');
        Schema::dropIfExists('departments');
        Schema::enableForeignKeyConstraints();
    }
};
