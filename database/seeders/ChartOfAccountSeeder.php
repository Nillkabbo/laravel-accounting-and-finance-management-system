<?php

namespace Database\Seeders;

use App\Models\AccountType;
use App\Models\ChartOfAccount;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ChartOfAccountSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // 1. Define Account Types
        $types = [
            ['name' => 'Asset', 'slug' => 'asset', 'normal_balance' => 'debit'],
            ['name' => 'Liability', 'slug' => 'liability', 'normal_balance' => 'credit'],
            ['name' => 'Equity', 'slug' => 'equity', 'normal_balance' => 'credit'],
            ['name' => 'Revenue', 'slug' => 'revenue', 'normal_balance' => 'credit'],
            ['name' => 'Expense', 'slug' => 'expense', 'normal_balance' => 'debit'],
        ];

        $createdTypes = [];
        foreach ($types as $type) {
            $createdTypes[$type['slug']] = AccountType::firstOrCreate(
                ['slug' => $type['slug']],
                $type
            );
        }

        // 2. Define Chart of Accounts
        $accounts = [
            // Assets (1xxx)
            ['code' => '1010', 'name' => 'Cash on Hand', 'type' => 'asset'],
            ['code' => '1020', 'name' => 'Bank Account (Primary)', 'type' => 'asset'],
            ['code' => '1100', 'name' => 'Accounts Receivable', 'type' => 'asset'],
            ['code' => '1200', 'name' => 'Inventory', 'type' => 'asset'],
            ['code' => '1500', 'name' => 'Equipment & Machinery', 'type' => 'asset'],

            // Liabilities (2xxx)
            ['code' => '2010', 'name' => 'Accounts Payable', 'type' => 'liability'],
            ['code' => '2100', 'name' => 'Payroll Payable', 'type' => 'liability'],
            ['code' => '2200', 'name' => 'Sales Tax Payable', 'type' => 'liability'],

            // Equity (3xxx)
            ['code' => '3010', 'name' => 'Owner’s Capital', 'type' => 'equity'],
            ['code' => '3020', 'name' => 'Retained Earnings', 'type' => 'equity'],

            // Revenue (4xxx)
            ['code' => '4010', 'name' => 'Sales Revenue', 'type' => 'revenue'],
            ['code' => '4020', 'name' => 'Service Revenue', 'type' => 'revenue'],
            ['code' => '4030', 'name' => 'Consulting Income', 'type' => 'revenue'],

            // Expenses (5xxx)
            ['code' => '5010', 'name' => 'Salary & Wages', 'type' => 'expense'],
            ['code' => '5020', 'name' => 'Rent Expense', 'type' => 'expense'],
            ['code' => '5030', 'name' => 'Utilities Expense', 'type' => 'expense'],
            ['code' => '5040', 'name' => 'Marketing & Advertising', 'type' => 'expense'],
            ['code' => '5050', 'name' => 'Office Supplies', 'type' => 'expense'],
            ['code' => '5060', 'name' => 'Software Subscriptions', 'type' => 'expense'],
            ['code' => '5070', 'name' => 'Travel & Meals', 'type' => 'expense'],
        ];

        foreach ($accounts as $account) {
            ChartOfAccount::updateOrCreate(
                ['code' => $account['code']],
                [
                    'name' => $account['name'],
                    'account_type_id' => $createdTypes[$account['type']]->id,
                    'balance' => 0, // Initial balance 0, will be updated by transactions
                ]
            );
        }
    }
}
