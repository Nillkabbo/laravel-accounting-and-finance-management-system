<?php

namespace Database\Seeders;

use App\Models\ChartOfAccount;
use App\Models\GeneralLedger;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class LedgerSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        if (!Schema::hasTable((new GeneralLedger())->getTable())) {
            return;
        }

        $accounts = ChartOfAccount::whereIn('code', ['1010', '1020', '4010', '5010'])->get()->keyBy('code');

        $entries = [
            [
                'code' => '1010',
                'debit' => 5000,
                'credit' => 0,
                'date' => now()->subDays(3)->toDateString(),
                'reference_type' => 'InitialCapital',
                'reference_id' => 1,
            ],
            [
                'code' => '4010',
                'debit' => 0,
                'credit' => 3500,
                'date' => now()->subDays(2)->toDateString(),
                'reference_type' => 'Income',
                'reference_id' => 100,
            ],
            [
                'code' => '5010',
                'debit' => 1200,
                'credit' => 0,
                'date' => now()->subDay()->toDateString(),
                'reference_type' => 'Expense',
                'reference_id' => 200,
            ],
            [
                'code' => '1020',
                'debit' => 0,
                'credit' => 1300,
                'date' => now()->toDateString(),
                'reference_type' => 'BankTransfer',
                'reference_id' => 300,
            ],
        ];

        $balances = [];

        foreach ($entries as $entry) {
            $account = $accounts[$entry['code']] ?? null;
            if (!$account) {
                continue;
            }

            $code = $entry['code'];
            $balances[$code] = bcadd(
                $balances[$code] ?? '0',
                bcsub(number_format($entry['debit'], 2, '.', ''), number_format($entry['credit'], 2, '.', ''), 2),
                2
            );

            GeneralLedger::create([
                'chart_of_account_id' => $account->id,
                'date' => $entry['date'],
                'debit' => $entry['debit'],
                'credit' => $entry['credit'],
                'balance' => $balances[$code],
                'reference_type' => $entry['reference_type'],
                'reference_id' => $entry['reference_id'],
            ]);
        }
    }
}
