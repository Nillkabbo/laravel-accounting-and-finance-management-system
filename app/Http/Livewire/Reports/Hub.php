<?php

namespace App\Http\Livewire\Reports;

use App\Services\ReportService;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class Hub extends Component
{
    public ?string $from = null;
    public ?string $to = null;
    public ?int $periodMonth = null;
    public ?int $periodYear = null;
    public ?string $payrollStatus = null;
    public ?int $budgetMonth = null;
    public ?int $budgetYear = null;
    public ?string $budgetStatus = null;
    public ?string $statementsAsOf = null;

    protected ReportService $service;

    public function mount(ReportService $service): void
    {
        $this->service = $service;
        $this->periodMonth = now()->month;
        $this->periodYear = now()->year;
        $this->budgetMonth = now()->month;
        $this->budgetYear = now()->year;
        $this->statementsAsOf = now()->toDateString();
    }

    public function render()
    {
        $payrollFilters = $this->cleanPayrollFilters();
        $budgetFilters = $this->cleanBudgetFilters();
        $statementFilters = $this->cleanStatementFilters();

        $payroll = Schema::hasTable('payrolls')
            ? $this->service->payrollReport($payrollFilters)
            : $this->emptyPayrollSnapshot();

        $budgets = Schema::hasTable('budgets')
            ? $this->service->budgetReport($budgetFilters)
            : [];

        $statements = Schema::hasTable('general_ledger')
            ? $this->service->financialStatements($statementFilters)
            : $this->emptyStatementSnapshot();

        return view('livewire.reports.hub', [
            'payroll' => $payroll,
            'budgets' => $budgets,
            'statements' => $statements,
        ]);
    }

    protected function cleanPayrollFilters(): array
    {
        return array_filter([
            'from' => $this->from,
            'to' => $this->to,
            'status' => $this->payrollStatus,
            'period_month' => $this->periodMonth,
            'period_year' => $this->periodYear,
        ], fn ($value) => $value !== null && $value !== '');
    }

    protected function cleanBudgetFilters(): array
    {
        return array_filter([
            'period_month' => $this->budgetMonth,
            'period_year' => $this->budgetYear,
            'status' => $this->budgetStatus,
        ], fn ($value) => $value !== null && $value !== '');
    }

    protected function cleanStatementFilters(): array
    {
        return array_filter([
            'from' => $this->from,
            'to' => $this->to,
            'as_of' => $this->statementsAsOf,
        ], fn ($value) => $value !== null && $value !== '');
    }

    protected function emptyPayrollSnapshot(): array
    {
        return [
            'monthly' => [],
            'yearly' => [],
            'by_employee' => [],
            'by_status' => [],
        ];
    }

    protected function emptyStatementSnapshot(): array
    {
        return [
            'profit_loss' => [
                'revenue' => 0,
                'expenses' => 0,
                'net_income' => 0,
            ],
            'balance_sheet' => [
                'as_of' => now()->toDateString(),
                'assets' => 0,
                'liabilities' => 0,
                'equity' => 0,
            ],
        ];
    }
}
