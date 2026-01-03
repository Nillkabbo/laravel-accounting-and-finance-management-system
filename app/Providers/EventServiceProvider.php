<?php

namespace App\Providers;

use App\Events\ExpenseCreated;
use App\Events\IncomeCreated;
use App\Events\PayrollPaid;
use App\Listeners\PostExpenseToJournal;
use App\Listeners\PostIncomeToJournal;
use App\Listeners\PostPayrollToJournal;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        IncomeCreated::class => [
            PostIncomeToJournal::class,
        ],
        ExpenseCreated::class => [
            PostExpenseToJournal::class,
        ],
        PayrollPaid::class => [
            PostPayrollToJournal::class,
        ],
    ];

    public function boot(): void
    {
        parent::boot();
    }
}
