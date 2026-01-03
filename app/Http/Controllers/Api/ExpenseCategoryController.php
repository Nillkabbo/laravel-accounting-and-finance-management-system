<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreExpenseCategoryRequest;
use App\Http\Requests\UpdateExpenseCategoryRequest;
use App\Models\ExpenseCategory;
use App\Repositories\ExpenseCategoryRepository;
use App\Services\ExpenseCategoryService;
use function App\Helpers\logActivity;

class ExpenseCategoryController extends ApiController
{
    public function __construct(
        private ExpenseCategoryService $service,
        private ExpenseCategoryRepository $repository
    ) {
        $this->authorizeResource(ExpenseCategory::class, 'expense_category');
    }

    public function index()
    {
        $this->authorize('viewAny', ExpenseCategory::class);

        return $this->successResponse($this->repository->all());
    }

    public function store(StoreExpenseCategoryRequest $request)
    {
        $category = $this->service->create($request->validated());
        logActivity('expense_category.created', ExpenseCategory::class, $category->id);

        return $this->createdResponse($category);
    }

    public function show(ExpenseCategory $expense_category)
    {
        return $this->successResponse($expense_category);
    }

    public function update(UpdateExpenseCategoryRequest $request, ExpenseCategory $expense_category)
    {
        $category = $this->service->update($expense_category, $request->validated());
        logActivity('expense_category.updated', ExpenseCategory::class, $category->id);

        return $this->successResponse($category);
    }

    public function destroy(ExpenseCategory $expense_category)
    {
        logActivity('expense_category.deleted', ExpenseCategory::class, $expense_category->id);
        $expense_category->delete();

        return $this->successResponse([], 'Expense category deleted.');
    }
}
