<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreIncomeCategoryRequest;
use App\Http\Requests\UpdateIncomeCategoryRequest;
use App\Models\IncomeCategory;
use App\Repositories\IncomeCategoryRepository;
use App\Services\IncomeCategoryService;
use function App\Helpers\logActivity;

class IncomeCategoryController extends ApiController
{
    public function __construct(
        private IncomeCategoryService $service,
        private IncomeCategoryRepository $repository
    ) {
        $this->authorizeResource(IncomeCategory::class, 'income_category');
    }

    public function index()
    {
        $this->authorize('viewAny', IncomeCategory::class);

        return $this->successResponse($this->repository->all());
    }

    public function store(StoreIncomeCategoryRequest $request)
    {
        $category = $this->service->create($request->validated());
        logActivity('income_category.created', IncomeCategory::class, $category->id);

        return $this->createdResponse($category);
    }

    public function show(IncomeCategory $income_category)
    {
        return $this->successResponse($income_category);
    }

    public function update(UpdateIncomeCategoryRequest $request, IncomeCategory $income_category)
    {
        $category = $this->service->update($income_category, $request->validated());
        logActivity('income_category.updated', IncomeCategory::class, $category->id);

        return $this->successResponse($category);
    }

    public function destroy(IncomeCategory $income_category)
    {
        logActivity('income_category.deleted', IncomeCategory::class, $income_category->id);
        $income_category->delete();

        return $this->successResponse([], 'Income category deleted.');
    }
}
