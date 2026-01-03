<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\Expense;
use App\Models\Payroll;
use App\Repositories\BudgetRepository;
use App\Repositories\ExpenseRepository;
use App\Repositories\PayrollRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class ReportService
{
    public function __construct(
        private IncomeReportService $incomeReportService,
        private ExpenseRepository $expenseRepository,
        private PayrollRepository $payrollRepository,
        private BudgetRepository $budgetRepository,
        private BudgetComparisonService $budgetComparisonService,
        private FinancialStatementService $financialStatementService
    ) {
    }

    public function incomeReport(array $filters = []): array
    {
        return $this->incomeReportService->report($filters);
    }

    public function expenseReport(array $filters = []): array
    {
        $expenses = $this->getExpenses($filters);

        return [
            'monthly' => $this->aggregateByDate($expenses, 'Y-m', 'period'),
            'yearly' => $this->aggregateByDate($expenses, 'Y', 'year'),
            'by_category' => $this->groupByRelation($expenses, 'category', 'category_id', 'category'),
            'by_department' => $this->groupByRelation($expenses, 'department', 'department_id', 'department'),
            'by_status' => $this->groupByStatus($expenses),
        ];
    }

    public function payrollReport(array $filters = []): array
    {
        $payrolls = $this->getPayrolls($filters);

        return [
            'monthly' => $this->aggregatePayrollByPeriod($payrolls),
            'yearly' => $this->aggregatePayrollByPeriod($payrolls, 'Y'),
            'by_employee' => $this->groupPayrollByEmployee($payrolls),
            'by_status' => $this->groupPayrollByStatus($payrolls),
        ];
    }

    public function budgetReport(array $filters = []): array
    {
        $budgets = $this->budgetRepository->filter($filters)
            ->with(['department', 'items.chartOfAccount'])
            ->orderByDesc('period_year')
            ->orderByDesc('period_month')
            ->get();

        return $budgets->map(fn (Budget $budget) => $this->budgetComparisonService->compareBudget($budget))->toArray();
    }

    public function financialStatements(array $filters = []): array
    {
        return [
            'profit_loss' => $this->financialStatementService->profitLoss($filters['from'] ?? null, $filters['to'] ?? null),
            'balance_sheet' => $this->financialStatementService->balanceSheet($filters['as_of'] ?? null),
        ];
    }

    protected function getExpenses(array $filters): Collection
    {
        $query = $this->expenseRepository->query()->with(['category', 'department']);

        $this->applyDateFilters($query, $filters);

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (!empty($filters['department_id'])) {
            $query->where('department_id', $filters['department_id']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        return $query->get();
    }

    protected function aggregateByDate(Collection $items, string $format, string $key): array
    {
        return $items
            ->groupBy(fn (Expense $expense) => $expense->date->format($format))
            ->sortKeys()
            ->map(fn (Collection $group, string $period) => [
                $key => $period,
                'total' => (float) $group->sum('amount'),
            ])
            ->values()
            ->toArray();
    }

    protected function groupByRelation(Collection $items, string $relation, string $idKey, string $labelKey): array
    {
        return $items
            ->groupBy(fn (Expense $item) => $item->{$relation}?->id)
            ->filter(fn (Collection $group, $key) => $key !== null)
            ->map(fn (Collection $group, $key) => [
                $idKey => (int) $key,
                $labelKey => $group->first()->{$relation}->name ?? 'Unknown',
                'total' => (float) $group->sum('amount'),
            ])
            ->sortByDesc(fn (array $entry) => $entry['total'])
            ->values()
            ->toArray();
    }

    protected function groupByStatus(Collection $items): array
    {
        return $items
            ->groupBy('status')
            ->map(fn (Collection $group, string $status) => [
                'status' => $status,
                'total' => (float) $group->sum('amount'),
                'count' => $group->count(),
            ])
            ->values()
            ->toArray();
    }

    protected function getPayrolls(array $filters): Collection
    {
        $query = $this->payrollRepository->query()->with('employee.user');

        $this->applyPayrollDateFilters($query, $filters);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['employee_id'])) {
            $query->where('employee_id', $filters['employee_id']);
        }

        return $query->get();
    }

    protected function applyPayrollDateFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['from'])) {
            $from = Carbon::parse($filters['from']);
            $query->where(function (Builder $builder) use ($from) {
                $builder->where('period_year', '>', $from->year)
                    ->orWhere(function (Builder $builder) use ($from) {
                        $builder->where('period_year', $from->year)
                            ->where('period_month', '>=', $from->month);
                    });
            });
        }

        if (!empty($filters['to'])) {
            $to = Carbon::parse($filters['to']);
            $query->where(function (Builder $builder) use ($to) {
                $builder->where('period_year', '<', $to->year)
                    ->orWhere(function (Builder $builder) use ($to) {
                        $builder->where('period_year', $to->year)
                            ->where('period_month', '<=', $to->month);
                    });
            });
        }

        if (!empty($filters['period_month'])) {
            $query->where('period_month', $filters['period_month']);
        }

        if (!empty($filters['period_year'])) {
            $query->where('period_year', $filters['period_year']);
        }
    }

    protected function aggregatePayrollByPeriod(Collection $payrolls, string $format = 'Y-m'): array
    {
        return $payrolls
            ->groupBy(fn (Payroll $payroll) => $format === 'Y'
                ? (string) $payroll->period_year
                : sprintf('%04d-%02d', $payroll->period_year, $payroll->period_month))
            ->sortKeys()
            ->map(fn (Collection $group, string $period) => [
                'period' => $period,
                'total_net' => (float) $group->sum('net_salary'),
                'total_gross' => (float) $group->sum('gross_salary'),
            ])
            ->values()
            ->toArray();
    }

    protected function groupPayrollByEmployee(Collection $payrolls): array
    {
        return $payrolls
            ->groupBy(fn (Payroll $payroll) => $payroll->employee?->id)
            ->filter(fn (Collection $group, $key) => $key !== null)
            ->map(fn (Collection $group) => [
                'employee_id' => $group->first()->employee->id,
                'employee_name' => $group->first()->employee->user->name,
                'total_net' => (float) $group->sum('net_salary'),
                'total_gross' => (float) $group->sum('gross_salary'),
            ])
            ->values()
            ->toArray();
    }

    protected function groupPayrollByStatus(Collection $payrolls): array
    {
        return $payrolls
            ->groupBy('status')
            ->map(fn (Collection $group, string $status) => [
                'status' => $status,
                'total' => (float) $group->sum('net_salary'),
                'count' => $group->count(),
            ])
            ->values()
            ->toArray();
    }

    protected function applyDateFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['from'])) {
            $query->whereDate('date', '>=', $filters['from']);
        }

        if (!empty($filters['to'])) {
            $query->whereDate('date', '<=', $filters['to']);
        }
    }
}
