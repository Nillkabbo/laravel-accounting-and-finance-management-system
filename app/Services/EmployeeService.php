<?php

namespace App\Services;

use App\Models\Employee;
use App\Repositories\EmployeeRepository;

class EmployeeService extends BaseService
{
    public function __construct(EmployeeRepository $repository)
    {
        parent::__construct($repository);
    }

    public function attachUser(Employee $employee, int $userId): Employee
    {
        return $this->repository->update($employee, ['user_id' => $userId]);
    }
}
