<?php

namespace App\Http\Livewire\Dashboard;

use Livewire\Component;
use App\Models\Budget;
use App\Models\Expense;
use App\Models\Income;
use App\Models\Payroll;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

class Summary extends Component
{
    public ?string $periodLabel = null;
    public float $monthlyIncome = 0;
    public float $monthlyExpense = 0;
    public float $netIncome = 0;
    public float $payrollSpend = 0;
    public int $activeBudgets = 0;
    public int $budgetAlerts = 0;

    public function mount(): void
    {
        $today = Carbon::today();
        $this->periodLabel = $today->format('F Y');

        $this->monthlyIncome = $this->sumIfTableExists(Income::class, 'date', $today);
        $this->monthlyExpense = $this->sumIfTableExists(Expense::class, 'date', $today);
        $this->netIncome = $this->monthlyIncome - $this->monthlyExpense;

        $this->payrollSpend = $this->sumPayrollIfTableExists($today);

        $this->activeBudgets = Schema::hasTable('budgets')
            ? Budget::whereIn('status', ['planned', 'approved'])->count()
            : 0;
        $this->budgetAlerts = Schema::hasTable('budget_alerts')
            ? Budget::whereHas('alerts', fn ($q) => $q->where('status', 'open'))->count()
            : 0;
    }

    protected function sumIfTableExists(string $modelClass, string $dateColumn, Carbon $today): float
    {
        if (!Schema::hasTable((new $modelClass)->getTable())) {
            return 0;
        }

        return (float) $modelClass::whereYear($dateColumn, $today->year)
            ->whereMonth($dateColumn, $today->month)
            ->sum('amount');
    }

    protected function sumPayrollIfTableExists(Carbon $today): float
    {
        if (!Schema::hasTable((new Payroll)->getTable())) {
            return 0;
        }

        return (float) Payroll::where('status', 'paid')
            ->where('period_year', $today->year)
            ->where('period_month', $today->month)
            ->sum('net_salary');
    }

    public function render()
    {
        return view('livewire.dashboard.summary');
    }
}
