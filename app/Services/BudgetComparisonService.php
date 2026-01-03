<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\BudgetItem;
use App\Repositories\GeneralLedgerRepository;
use Illuminate\Support\Carbon;

class BudgetComparisonService
{
    public function __construct(private GeneralLedgerRepository $ledgerRepository)
    {
    }

    public function compareBudget(Budget $budget): array
    {
        $items = $budget->items()->with('chartOfAccount')->get();
        $period = Carbon::create($budget->period_year, $budget->period_month, 1);
        $itemComparisons = $items->map(fn (BudgetItem $item) => $this->mapItem($item, $period));

        $totalActual = $itemComparisons->sum('actual_amount');
        $totalBudgeted = (float) $budget->total_amount;

        return [
            'budget' => [
                'id' => $budget->id,
                'name' => $budget->name,
                'period_month' => $budget->period_month,
                'period_year' => $budget->period_year,
                'department' => $budget->department,
                'status' => $budget->status,
                'total_budgeted' => $totalBudgeted,
                'total_actual' => round($totalActual, 2),
                'variance' => round($totalActual - $totalBudgeted, 2),
            ],
            'items' => $itemComparisons->toArray(),
        ];
    }

    protected function mapItem(BudgetItem $item, Carbon $period): array
    {
        $actual = $this->actualAmount($item->chart_of_account_id, $period);
        $variance = round($actual - (float) $item->allocated_amount, 2);

        return [
            'id' => $item->id,
            'chart_of_account' => $item->chartOfAccount,
            'allocated_amount' => (float) $item->allocated_amount,
            'actual_amount' => $actual,
            'variance' => $variance,
            'overspent' => $variance > 0,
        ];
    }

    protected function actualAmount(int $chartAccountId, Carbon $period): float
    {
        $start = $period->copy()->startOfMonth()->toDateString();
        $end = $period->copy()->endOfMonth()->toDateString();

        $query = $this->ledgerRepository->query()->where('chart_of_account_id', $chartAccountId)
            ->whereBetween('date', [$start, $end]);

        $debit = (float) $query->sum('debit');
        $credit = (float) $query->sum('credit');

        return round(max(0, $debit - $credit), 2);
    }
}
