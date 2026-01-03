<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreIncomeSourceRequest;
use App\Http\Requests\UpdateIncomeSourceRequest;
use App\Models\IncomeSource;
use App\Repositories\IncomeSourceRepository;
use App\Services\IncomeSourceService;
use function App\Helpers\logActivity;

class IncomeSourceController extends ApiController
{
    public function __construct(
        private IncomeSourceService $service,
        private IncomeSourceRepository $repository
    ) {
        $this->authorizeResource(IncomeSource::class, 'income_source');
    }

    public function index()
    {
        $this->authorize('viewAny', IncomeSource::class);

        return $this->successResponse($this->repository->all());
    }

    public function store(StoreIncomeSourceRequest $request)
    {
        $source = $this->service->create($request->validated());
        logActivity('income_source.created', IncomeSource::class, $source->id);

        return $this->createdResponse($source);
    }

    public function show(IncomeSource $income_source)
    {
        return $this->successResponse($income_source);
    }

    public function update(UpdateIncomeSourceRequest $request, IncomeSource $income_source)
    {
        $source = $this->service->update($income_source, $request->validated());
        logActivity('income_source.updated', IncomeSource::class, $source->id);

        return $this->successResponse($source);
    }

    public function destroy(IncomeSource $income_source)
    {
        logActivity('income_source.deleted', IncomeSource::class, $income_source->id);
        $income_source->delete();

        return $this->successResponse([], 'Income source deleted.');
    }
}
