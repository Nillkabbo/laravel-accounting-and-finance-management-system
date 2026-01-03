<?php

namespace App\Console;

use App\Jobs\CheckBudgetAlerts;
use App\Jobs\GenerateMonthlyPayroll;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        $schedule->job(new GenerateMonthlyPayroll())->monthlyOn(1, '00:00');
        $schedule->job(new CheckBudgetAlerts())->dailyAt('01:00');
    }

    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
