<?php

namespace App\Repositories;

use App\Models\Payroll;

class PayrollRepository extends BaseRepository
{
    public function __construct(Payroll $model)
    {
        parent::__construct($model);
    }

    public function existsForPeriod(int $employeeId, int $month, int $year): bool
    {
        return $this->model->where('employee_id', $employeeId)
            ->where('period_month', $month)
            ->where('period_year', $year)
            ->exists();
    }
}
