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

        $accounts = [
            ['code' => '1010', 'name' => 'Cash on Hand', 'type' => 'asset'],
            ['code' => '1020', 'name' => 'Bank Account', 'type' => 'asset'],
            ['code' => '2010', 'name' => 'Accounts Payable', 'type' => 'liability'],
            ['code' => '3010', 'name' => 'Owner’s Equity', 'type' => 'equity'],
            ['code' => '4010', 'name' => 'Service Revenue', 'type' => 'revenue'],
            ['code' => '5010', 'name' => 'Salary Expense', 'type' => 'expense'],
        ];

        foreach ($accounts as $account) {
            ChartOfAccount::updateOrCreate(
                ['code' => $account['code']],
                [
                    'name' => $account['name'],
                    'account_type_id' => $createdTypes[$account['type']]->id,
                    'balance' => 0,
                ]
            );
        }
    }
}
