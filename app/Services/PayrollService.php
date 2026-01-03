<?php

namespace App\Services;

use App\Events\PayrollPaid;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\PayrollItem;
use App\Repositories\PayrollRepository;
use App\Repositories\PayrollItemRepository;
use Illuminate\Support\Facades\Auth;

class PayrollService
{
    public function __construct(
        private PayrollRepository $payrollRepository,
        private PayrollItemRepository $itemRepository,
        private PayrollCalculationService $calculationService
    ) {
    }

    public function generate(Employee $employee, int $month, int $year, ?int $initiatedBy = null): Payroll
    {
        if ($this->payrollRepository->existsForPeriod($employee->id, $month, $year)) {
            throw new \RuntimeException('Payroll already generated for this period.');
        }

        $details = $this->calculationService->calculate($employee, $month, $year);

        $payroll = $this->payrollRepository->create([
            'employee_id' => $employee->id,
            'period_month' => $month,
            'period_year' => $year,
            'gross_salary' => $details['gross'],
            'net_salary' => $details['net'],
            'status' => 'pending',
        ]);

        foreach ($details['items'] as $item) {
            $this->itemRepository->create([
                'payroll_id' => $payroll->id,
                'type' => $item['type'],
                'name' => $item['name'],
                'amount' => $item['amount'],
            ]);
        }

        event(new PayrollPaid($payroll, $initiatedBy ?? Auth::id()));

        return $payroll;
    }
}
