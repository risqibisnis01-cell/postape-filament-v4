<?php

namespace Database\Seeders;

use App\Enums\AccountType;
use App\Models\Account;
use App\Models\Company;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        // Get all companies. If you have many, you might want to filter specific ones.
        $companies = Company::all();

        foreach ($companies as $company) {
            $this->seedAccountsForCompany($company);
        }
    }

    protected function seedAccountsForCompany(Company $company): void
    {
        $accounts = [
            // --- ASSETS (1xxxx) ---
            [
                'code' => '1000',
                'name' => 'Assets',
                'type' => AccountType::Asset,
                'is_system' => true,
                'children' => [
                    ['code' => '1100', 'name' => 'Cash & Bank', 'is_system' => false],
                    ['code' => '1200', 'name' => 'Accounts Receivable', 'is_system' => true], // Auto-used by Sales
                    ['code' => '1300', 'name' => 'Inventory Asset', 'is_system' => true], // Auto-used by Stock
                ]
            ],

            // --- LIABILITIES (2xxxx) ---
            [
                'code' => '2000',
                'name' => 'Liabilities',
                'type' => AccountType::Liability,
                'is_system' => true,
                'children' => [
                    ['code' => '2100', 'name' => 'Accounts Payable', 'is_system' => true], // Auto-used by PO
                    ['code' => '2200', 'name' => 'Tax Payable', 'is_system' => true],
                ]
            ],

            // --- EQUITY (3xxxx) ---
            [
                'code' => '3000',
                'name' => 'Equity',
                'type' => AccountType::Equity,
                'is_system' => true,
                'children' => [
                    ['code' => '3100', 'name' => 'Owner\'s Capital', 'is_system' => false],
                    ['code' => '3200', 'name' => 'Retained Earnings', 'is_system' => true],
                ]
            ],

            // --- REVENUE (4xxxx) ---
            [
                'code' => '4000',
                'name' => 'Revenue',
                'type' => AccountType::Revenue,
                'is_system' => true,
                'children' => [
                    ['code' => '4100', 'name' => 'Sales Revenue', 'is_system' => true],
                    ['code' => '4200', 'name' => 'Other Income', 'is_system' => false],
                ]
            ],

            // --- EXPENSES (5xxxx) ---
            [
                'code' => '5000',
                'name' => 'Expenses',
                'type' => AccountType::Expense,
                'is_system' => true,
                'children' => [
                    ['code' => '5100', 'name' => 'Cost of Goods Sold (COGS)', 'is_system' => true],
                    ['code' => '5200', 'name' => 'Operational Expenses', 'is_system' => false],
                ]
            ],
        ];

        foreach ($accounts as $parentData) {
            // 1. Create Parent
            $parent = Account::firstOrCreate(
                ['company_id' => $company->id, 'code' => $parentData['code']],
                [
                    'name' => $parentData['name'],
                    'type' => $parentData['type'],
                    'is_system' => $parentData['is_system'],
                    'balance' => 0
                ]
            );

            // 2. Create Children
            if (isset($parentData['children'])) {
                foreach ($parentData['children'] as $childData) {
                    Account::firstOrCreate(
                        ['company_id' => $company->id, 'code' => $childData['code']],
                        [
                            'name' => $childData['name'],
                            'type' => $parentData['type'], // Inherit type from parent
                            'parent_id' => $parent->id,
                            'is_system' => $childData['is_system'],
                            'balance' => 0
                        ]
                    );
                }
            }
        }
    }
}
