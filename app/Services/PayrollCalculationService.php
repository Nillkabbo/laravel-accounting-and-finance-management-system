<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\SalaryStructure;

class PayrollCalculationService
{
    public function calculate(Employee $employee, int $month, int $year): array
    {
        $structure = SalaryStructure::where('employee_id', $employee->id)->latest('id')->first();
        if (!$structure) {
            throw new \RuntimeException('Salary structure missing.');
        }

        $gross = $structure->type === 'hourly'
            ? (float) $structure->hourly_rate * 160
            : (float) $structure->base_salary;

        $net = $gross; // placeholder

        return [
            'gross' => $gross,
            'net' => $net,
            'items' => [
                [
                    'type' => 'allowance',
                    'name' => 'Base salary',
                    'amount' => $gross,
                ],
            ],
        ];
    }
}
