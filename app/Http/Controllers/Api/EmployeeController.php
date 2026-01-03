<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Repositories\EmployeeRepository;
use App\Services\EmployeeService;
use function App\Helpers\logActivity;

class EmployeeController extends ApiController
{
    public function __construct(
        private EmployeeService $service,
        private EmployeeRepository $repository
    ) {
        $this->authorizeResource(Employee::class, 'employee');
    }

    public function index()
    {
        $this->authorize('viewAny', Employee::class);

        return $this->successResponse($this->repository->paginate());
    }

    public function store(StoreEmployeeRequest $request)
    {
        $employee = $this->service->create($request->validated());
        logActivity('employee.created', Employee::class, $employee->id);

        return $this->createdResponse($employee);
    }

    public function show(Employee $employee)
    {
        return $this->successResponse($employee);
    }

    public function update(UpdateEmployeeRequest $request, Employee $employee)
    {
        $updated = $this->service->update($employee, $request->validated());
        logActivity('employee.updated', Employee::class, $updated->id);

        return $this->successResponse($updated);
    }

    public function destroy(Employee $employee)
    {
        logActivity('employee.deleted', Employee::class, $employee->id);
        $employee->delete();

        return $this->successResponse([], 'Employee deleted.');
    }
}
