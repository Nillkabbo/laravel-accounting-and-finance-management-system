<?php

namespace App\Services;

use App\Models\ChartOfAccount;
use App\Repositories\GeneralLedgerRepository;
use Illuminate\Support\Carbon;

class FinancialStatementService
{
    public function __construct(private GeneralLedgerRepository $ledgerRepository)
    {
    }

    public function profitLoss(?string $from = null, ?string $to = null): array
    {
        $revenue = $this->sumByAccountType('revenue', $from, $to, true);
        $expenses = $this->sumByAccountType('expense', $from, $to, false);

        return [
            'revenue' => $revenue,
            'expenses' => $expenses,
            'net_income' => round($revenue - $expenses, 2),
        ];
    }

    public function balanceSheet(?string $asOf = null): array
    {
        $asOf = $asOf ?? Carbon::now()->toDateString();

        return [
            'as_of' => $asOf,
            'assets' => $this->balanceByType('asset', $asOf),
            'liabilities' => $this->balanceByType('liability', $asOf),
            'equity' => $this->balanceByType('equity', $asOf),
        ];
    }

    private function sumByAccountType(string $slug, ?string $from, ?string $to, bool $creditPositive): float
    {
        $query = $this->ledgerRepository->query()
            ->selectRaw('COALESCE(SUM(general_ledger.credit - general_ledger.debit), 0) as total')
            ->join('chart_of_accounts', 'general_ledger.chart_of_account_id', '=', 'chart_of_accounts.id')
            ->join('account_types', 'chart_of_accounts.account_type_id', '=', 'account_types.id')
            ->where('account_types.slug', $slug);

        $this->applyDateFilters($query, $from, $to);

        $total = (float) ($query->value('total') ?? 0);

        return $creditPositive ? $total : abs($total);
    }

    private function balanceByType(string $slug, string $asOf): float
    {
        $accounts = ChartOfAccount::whereHas('accountType', function ($query) use ($slug) {
            $query->where('slug', $slug);
        })->get();

        $total = 0.0;

        foreach ($accounts as $account) {
            $balance = $this->ledgerRepository->query()
            ->where('chart_of_account_id', $account->id)
            ->whereDate('date', '<=', $asOf)
            ->orderByDesc('id')
            ->value('balance');

            $total += (float) ($balance ?? 0);
        }

        return round($total, 2);
    }

    private function applyDateFilters($query, ?string $from, ?string $to): void
    {
        if ($from) {
            $query->whereDate('general_ledger.date', '>=', $from);
        }

        if ($to) {
            $query->whereDate('general_ledger.date', '<=', $to);
        }
    }
}
