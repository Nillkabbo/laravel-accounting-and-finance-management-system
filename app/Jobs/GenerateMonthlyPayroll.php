<?php

namespace App\Jobs;

use App\Models\Employee;
use App\Services\PayrollService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateMonthlyPayroll implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(private ?int $month = null, private ?int $year = null)
    {
    }

    public function handle(PayrollService $payrollService): void
    {
        $month = $this->month ?? now()->month;
        $year = $this->year ?? now()->year;

        foreach (Employee::whereHas('salaryStructures')->cursor() as $employee) {
            try {
                $payrollService->generate($employee, $month, $year);
            } catch (\RuntimeException $exception) {
                // Duplicate payrolls already exist for this period, skip.
                continue;
            }
        }
    }
}
