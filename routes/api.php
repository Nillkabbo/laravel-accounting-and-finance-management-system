<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AuditController;
use App\Http\Controllers\Api\BackupController;
use App\Http\Controllers\Api\BudgetComparisonController;
use App\Http\Controllers\Api\BudgetController;
use App\Http\Controllers\Api\CompanyProfileController;
use App\Http\Controllers\Api\CurrencyController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DepartmentController;
use App\Http\Controllers\Api\ExportController;
use App\Http\Controllers\Api\ExpenseAttachmentController;
use App\Http\Controllers\Api\ExpenseCategoryController;
use App\Http\Controllers\Api\ExpenseController;
use App\Http\Controllers\Api\ExpenseApprovalController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\FinancialStatementController;
use App\Http\Controllers\Api\FinancialYearController;
use App\Http\Controllers\Api\IncomeCategoryController;
use App\Http\Controllers\Api\IncomeController;
use App\Http\Controllers\Api\IncomeReportController;
use App\Http\Controllers\Api\IncomeSourceController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\SalaryStructureController;
use App\Http\Controllers\Api\SystemSettingController;
use App\Http\Controllers\Api\TaxConfigurationController;
use App\Http\Controllers\Api\AccountTypeController;
use App\Http\Controllers\Api\ChartOfAccountController;
use App\Http\Controllers\Api\PayrollController;
use App\Http\Controllers\Api\JournalEntryController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\RestoreController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('auth/register', [AuthController::class, 'register']);
Route::post('auth/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('users', UserController::class);
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::prefix('dashboard')->group(function () {
            Route::get('summary', [DashboardController::class, 'summary']);
            Route::get('cash-flow', [DashboardController::class, 'cashFlow']);
            Route::get('expense-vs-budget', [DashboardController::class, 'expenseVsBudget']);
            Route::get('recent-activities', [DashboardController::class, 'recentActivities']);
        });
        Route::apiResource('income-categories', IncomeCategoryController::class);
        Route::apiResource('income-sources', IncomeSourceController::class);
        Route::apiResource('incomes', IncomeController::class);
        Route::get('reports/incomes', [IncomeReportController::class, 'index']);
        Route::apiResource('expense-categories', ExpenseCategoryController::class);
        Route::apiResource('budgets', BudgetController::class);
        Route::get('budget-comparison/{budget}', [BudgetComparisonController::class, 'show']);
        Route::get('budget-alerts', [BudgetComparisonController::class, 'alerts']);
        Route::prefix('settings')->group(function () {
            Route::apiResource('company-profiles', CompanyProfileController::class);
            Route::apiResource('currencies', CurrencyController::class);
            Route::apiResource('tax-configurations', TaxConfigurationController::class);
            Route::apiResource('financial-years', FinancialYearController::class);
            Route::patch('financial-years/{financial_year}/activate', [FinancialYearController::class, 'activate']);
            Route::apiResource('system-settings', SystemSettingController::class);
        });
        Route::prefix('audit')->group(function () {
            Route::get('logs', [AuditController::class, 'logs']);
            Route::get('login-history', [AuditController::class, 'loginHistory']);
            Route::get('data-changes', [AuditController::class, 'dataChanges']);
        });
        Route::apiResource('account-types', AccountTypeController::class);
        Route::prefix('reports')->group(function () {
            Route::get('income', [ReportController::class, 'income']);
            Route::get('expense', [ReportController::class, 'expense']);
            Route::get('payroll', [ReportController::class, 'payroll']);
            Route::get('budget', [ReportController::class, 'budget']);
            Route::get('statements', [ReportController::class, 'statements']);
        });
        Route::post('export', [ExportController::class, 'export']);
        Route::apiResource('backups', BackupController::class)->only(['index', 'store']);
        Route::post('restore', [RestoreController::class, 'restore']);
        Route::apiResource('chart-of-accounts', ChartOfAccountController::class);
        Route::apiResource('journal-entries', JournalEntryController::class)->only(['index', 'store', 'show']);
        Route::prefix('financial-statements')->group(function () {
            Route::get('profit-loss', [FinancialStatementController::class, 'profitLoss']);
            Route::get('balance-sheet', [FinancialStatementController::class, 'balanceSheet']);
        });
        Route::apiResource('departments', DepartmentController::class);
        Route::apiResource('expenses', ExpenseController::class);
        Route::post('expenses/{expense}/attachments', [ExpenseAttachmentController::class, 'store']);
        Route::get('expenses/attachments/{expense_attachment}', [ExpenseAttachmentController::class, 'show']);
        Route::post('expenses/{expense}/approvals', [ExpenseApprovalController::class, 'submit']);
        Route::patch('expense-approvals/{expense_approval}/approve', [ExpenseApprovalController::class, 'approve']);
        Route::patch('expense-approvals/{expense_approval}/reject', [ExpenseApprovalController::class, 'reject']);
        Route::apiResource('employees', EmployeeController::class);
        Route::post('employees/{employee}/salary-structures', [SalaryStructureController::class, 'store']);
        Route::apiResource('salary-structures', SalaryStructureController::class)->only(['index', 'show']);
        Route::post('employees/{employee}/payrolls', [PayrollController::class, 'generate']);
});
