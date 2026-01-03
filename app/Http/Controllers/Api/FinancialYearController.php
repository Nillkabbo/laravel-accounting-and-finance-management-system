<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreFinancialYearRequest;
use App\Http\Requests\UpdateFinancialYearRequest;
use App\Models\FinancialYear;
use App\Repositories\FinancialYearRepository;
use App\Services\FinancialYearService;
use function App\Helpers\logActivity;

class FinancialYearController extends ApiController
{
    public function __construct(
        private FinancialYearService $service,
        private FinancialYearRepository $repository
    ) {
        $this->authorizeResource(FinancialYear::class, 'financial_year');
    }

    public function index()
    {
        $this->authorize('viewAny', FinancialYear::class);

        return $this->successResponse($this->repository->all());
    }

    public function store(StoreFinancialYearRequest $request)
    {
        $payload = $request->validated();
        $year = $this->service->create($payload);
        logActivity('financial_year.created', FinancialYear::class, $year->id);

        return $this->createdResponse($year);
    }

    public function show(FinancialYear $financial_year)
    {
        return $this->successResponse($financial_year);
    }

    public function update(UpdateFinancialYearRequest $request, FinancialYear $financial_year)
    {
        $updated = $this->service->update($financial_year, $request->validated());
        logActivity('financial_year.updated', FinancialYear::class, $updated->id);

        return $this->successResponse($updated);
    }

    public function destroy(FinancialYear $financial_year)
    {
        logActivity('financial_year.deleted', FinancialYear::class, $financial_year->id);
        $financial_year->delete();

        return $this->successResponse([], 'Financial year deleted.');
    }

    public function activate(FinancialYear $financial_year)
    {
        $this->authorize('update', $financial_year);

        $activated = $this->service->activate($financial_year);
        logActivity('financial_year.activated', FinancialYear::class, $activated->id);

        return $this->successResponse($activated, 'Financial year activated.');
    }
}
