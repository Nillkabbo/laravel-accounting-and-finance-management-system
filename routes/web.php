<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

    Route::middleware([
        'auth:sanctum',
        config('jetstream.auth_session'),
        'verified',
    ])->group(function () {
        Route::get('/reports', \App\Http\Livewire\Reports\Hub::class)->name('reports.index');
        Route::get('/dashboard', \App\Http\Livewire\Dashboard\Page::class)->name('dashboard');
        Route::get('/income', \App\Http\Livewire\Income\IncomeList::class)->name('income.index');
        Route::get('/reports/income', \App\Http\Livewire\Reports\IncomeReport::class)->name('reports.income');
        Route::get('/reports/expense', \App\Http\Livewire\Reports\ExpenseReport::class)->name('reports.expense');
        Route::get('/expenses', \App\Http\Livewire\Expense\ExpenseList::class)->name('ui.expenses.index');
        Route::get('/payrolls', \App\Http\Livewire\Payroll\PayrollList::class)->name('payrolls.index');
        Route::get('/budgets', \App\Http\Livewire\Budget\BudgetList::class)->name('ui.budgets.index');
        Route::get('/chart-of-accounts', \App\Http\Livewire\Accounting\ChartOfAccountList::class)->name('ui.accounting.index');
        Route::get('/chart-of-accounts/journal-entries', \App\Http\Livewire\Accounting\JournalEntries::class)->name('ui.accounting.journals');
        Route::get('/settings', \App\Http\Livewire\Settings\SettingsHub::class)->name('settings.hub');
        Route::get('/settings/audit-logs', \App\Http\Livewire\Settings\AuditLogList::class)->name('settings.audit.logs');
        Route::get('/settings/backups', \App\Http\Livewire\Settings\BackupHub::class)->name('settings.backups');
        Route::get('/settings/departments', \App\Http\Livewire\Settings\DepartmentManager::class)->name('settings.departments');
        Route::get('/settings/employees', \App\Http\Livewire\Settings\EmployeeManager::class)->name('settings.employees');
    Route::get('/settings/categories', App\Http\Livewire\Settings\CategoryManager::class)->name('settings.categories');
        Route::get('/ledger-activity', \App\Http\Livewire\Accounting\LedgerActivity::class)->name('ledger.activity');
    });
