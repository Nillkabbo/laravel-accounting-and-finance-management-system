<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\SalaryStructure;
use App\Repositories\SalaryStructureRepository;

class SalaryStructureService extends BaseService
{
    public function __construct(SalaryStructureRepository $repository)
    {
        parent::__construct($repository);
    }

    public function assign(Employee $employee, array $attributes): SalaryStructure
    {
        return $this->repository->create(array_merge($attributes, ['employee_id' => $employee->id]));
    }
}
