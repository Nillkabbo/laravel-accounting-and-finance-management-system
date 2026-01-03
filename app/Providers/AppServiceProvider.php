<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
use App\Models\Income;
use App\Models\Expense;
use App\Models\Payroll;
use App\Observers\UserObserver;
use App\Observers\IncomeObserver;
use App\Observers\ExpenseObserver;
use App\Observers\PayrollObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        User::observe(UserObserver::class);
        Income::observe(IncomeObserver::class);
        Expense::observe(ExpenseObserver::class);
        Payroll::observe(PayrollObserver::class);
        //
    }
}
