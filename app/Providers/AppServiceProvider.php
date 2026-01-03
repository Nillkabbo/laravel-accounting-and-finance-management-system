<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use App\Models\User;
use App\Models\Income;
use App\Models\Expense;
use App\Models\Payroll;
use App\Observers\UserObserver;
use App\Observers\IncomeObserver;
use App\Observers\ExpenseObserver;
use App\Observers\PayrollObserver;
use App\Http\Livewire\Dashboard\Summary as DashboardSummary;
use App\Http\Livewire\Dashboard\RecentActivities;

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
        Livewire::component('dashboard.summary', DashboardSummary::class);
        Livewire::component('dashboard.recent-activities', RecentActivities::class);
        //
    }
}
