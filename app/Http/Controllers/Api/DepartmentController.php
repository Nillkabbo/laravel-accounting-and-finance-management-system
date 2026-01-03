<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Models\Department;
use App\Repositories\DepartmentRepository;
use App\Services\DepartmentService;
use function App\Helpers\logActivity;

class DepartmentController extends ApiController
{
    public function __construct(
        private DepartmentService $service,
        private DepartmentRepository $repository
    ) {
        $this->authorizeResource(Department::class, 'department');
    }

    public function index()
    {
        $this->authorize('viewAny', Department::class);

        return $this->successResponse($this->repository->all());
    }

    public function store(StoreDepartmentRequest $request)
    {
        $department = $this->service->create($request->validated());
        logActivity('department.created', Department::class, $department->id);

        return $this->createdResponse($department);
    }

    public function show(Department $department)
    {
        return $this->successResponse($department);
    }

    public function update(UpdateDepartmentRequest $request, Department $department)
    {
        $dept = $this->service->update($department, $request->validated());
        logActivity('department.updated', Department::class, $dept->id);

        return $this->successResponse($dept);
    }

    public function destroy(Department $department)
    {
        logActivity('department.deleted', Department::class, $department->id);
        $department->delete();

        return $this->successResponse([], 'Department deleted.');
    }
}
