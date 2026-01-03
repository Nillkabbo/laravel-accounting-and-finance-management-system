<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use App\Models\Budget;
use App\Models\Expense;
use App\Models\Income;
use App\Models\Payroll;
use App\Services\ReportService;
use Illuminate\Http\Request;
use function App\Helpers\logActivity;

class ReportController extends ApiController
{
    public function __construct(private ReportService $service)
    {
    }

    public function income(Request $request)
    {
        $this->authorize('viewAny', Income::class);

        $filters = $this->cleanFilters($request->only([
            'from',
            'to',
            'category_id',
            'source_id',
        ]));

        logActivity('report.income.viewed', Income::class, null, ['filters' => $filters]);

        return $this->successResponse($this->service->incomeReport($filters));
    }

    public function expense(Request $request)
    {
        $this->authorize('viewAny', Expense::class);

        $filters = $this->cleanFilters($request->only([
            'from',
            'to',
            'category_id',
            'department_id',
            'status',
        ]));

        logActivity('report.expense.viewed', Expense::class, null, ['filters' => $filters]);

        return $this->successResponse($this->service->expenseReport($filters));
    }

    public function payroll(Request $request)
    {
        $this->authorize('viewAny', Payroll::class);

        $filters = $this->cleanFilters($request->only([
            'from',
            'to',
            'period_month',
            'period_year',
            'status',
            'employee_id',
        ]));

        logActivity('report.payroll.viewed', Payroll::class, null, ['filters' => $filters]);

        return $this->successResponse($this->service->payrollReport($filters));
    }

    public function budget(Request $request)
    {
        $this->authorize('viewAny', Budget::class);

        $filters = $this->cleanFilters($request->only([
            'department_id',
            'period_month',
            'period_year',
            'status',
            'name',
        ]));

        logActivity('report.budget.viewed', Budget::class, null, ['filters' => $filters]);

        return $this->successResponse($this->service->budgetReport($filters));
    }

    public function statements(Request $request)
    {
        $this->authorize('viewAny', Income::class);

        $filters = $this->cleanFilters($request->only([
            'from',
            'to',
            'as_of',
        ]));

        logActivity('report.statements.viewed', Income::class, null, ['filters' => $filters]);

        return $this->successResponse($this->service->financialStatements($filters));
    }

    private function cleanFilters(array $filters): array
    {
        return array_filter($filters, fn ($value) => $value !== null && $value !== '');
    }
}
