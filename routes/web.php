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
        Route::get('/expenses', \App\Http\Livewire\Expense\ExpenseList::class)->name('expenses.index');
        Route::get('/payrolls', \App\Http\Livewire\Payroll\PayrollList::class)->name('payrolls.index');
        Route::get('/chart-of-accounts', \App\Http\Livewire\Accounting\ChartOfAccountList::class)->name('chart-of-accounts.index');
        Route::get('/chart-of-accounts/journal-entries', \App\Http\Livewire\Accounting\JournalEntries::class)->name('chart-of-accounts.journals');
        Route::get('/settings', \App\Http\Livewire\Settings\SettingsHub::class)->name('settings.hub');
    });
