<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define permissions
        $permissions = [
            // 1. Products & Categories
            'view_products',
            'create_products',
            'edit_products',
            'delete_products',
            'view_categories',
            'manage_categories',

            // 2. Stock Management
            'view_stock',
            'adjust_stock', // Stock Transactions
            'opname_stock', // Stock Opname

            // 3. Sales
            'view_sales',
            'create_sales', // Cashier
            'edit_sales',
            'approve_sales', // Manager (Complete Order)
            'view_customers',
            'manage_customers',

            // 4. Procurement (New)
            'view_suppliers',
            'manage_suppliers',
            'view_purchase_orders',
            'create_purchase_orders',
            'edit_purchase_orders',
            'receive_goods', // Specific permission for "Receive" action

            // 5. Finance & Accounting (New)
            'view_accounts', // Chart of Accounts
            'manage_accounts',
            'view_journal_entries',
            'create_journal_entries', // Manual Journals

            // 6. Reports (New)
            'view_financial_reports', // Access to Dashboard, P&L, Balance Sheet
            'export_data', // Access to Excel Exports

            // 7. HR & Settings
            'view_employees',
            'manage_employees',
            'view_departments',
            'manage_departments',
            'view_positions',
            'manage_positions',
            'manage_roles',

            // 8. System (New)
            'view_audit_logs', // Activity Log
            'manage_company_settings', // Currency, Theme
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            if (Permission::where('name', $permission)->doesntExist()) {
                Permission::create(['name' => $permission, 'guard_name' => 'web']);
            }
        }
    }
}
