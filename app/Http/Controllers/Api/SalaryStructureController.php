<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreSalaryStructureRequest;
use App\Models\Employee;
use App\Models\SalaryStructure;
use App\Repositories\SalaryStructureRepository;
use App\Services\SalaryStructureService;
use function App\Helpers\logActivity;

class SalaryStructureController extends ApiController
{
    public function __construct(
        private SalaryStructureService $service,
        private SalaryStructureRepository $repository
    ) {
    }

    public function index()
    {
        $this->authorize('viewAny', SalaryStructure::class);

        return $this->successResponse($this->repository->paginate());
    }

    public function store(StoreSalaryStructureRequest $request, Employee $employee)
    {
        $this->authorize('assign', SalaryStructure::class);
        $structure = $this->service->assign($employee, $request->validated());
        logActivity('salary_structure.assigned', SalaryStructure::class, $structure->id);

        return $this->createdResponse($structure);
    }

    public function show(SalaryStructure $salary_structure)
    {
        $this->authorize('view', $salary_structure);
        return $this->successResponse($salary_structure);
    }
}
