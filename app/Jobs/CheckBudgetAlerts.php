<?php

namespace App\Jobs;

use App\Models\Budget;
use App\Services\BudgetAlertService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CheckBudgetAlerts implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function handle(BudgetAlertService $alertService): void
    {
        Budget::whereIn('status', ['planned', 'approved'])
            ->with('items')
            ->cursor()
            ->each(fn (Budget $budget) => $alertService->evaluateBudget($budget));
    }
}
