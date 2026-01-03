<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\UpdateExpenseRequest;
use App\Models\Expense;
use App\Repositories\ExpenseRepository;
use App\Services\ExpenseService;
use function App\Helpers\logActivity;

class ExpenseController extends ApiController
{
    public function __construct(
        private ExpenseService $service,
        private ExpenseRepository $repository
    ) {
        $this->authorizeResource(Expense::class, 'expense');
    }

    public function index()
    {
        $this->authorize('viewAny', Expense::class);

        $incomes = $this->service->filter(request()->only(['category_id', 'department_id', 'status', 'from', 'to']))
            ->latest('date')
            ->paginate(15);

        return $this->successResponse($incomes);
    }

    public function store(StoreExpenseRequest $request)
    {
        $expense = $this->service->createWithUser($request->validated());
        logActivity('expense.created', Expense::class, $expense->id);

        return $this->createdResponse($expense);
    }

    public function show(Expense $expense)
    {
        return $this->successResponse($expense);
    }

    public function update(UpdateExpenseRequest $request, Expense $expense)
    {
        $updated = $this->service->updateExpense($expense, $request->validated());
        logActivity('expense.updated', Expense::class, $updated->id);

        return $this->successResponse($updated);
    }

    public function destroy(Expense $expense)
    {
        logActivity('expense.deleted', Expense::class, $expense->id);
        $expense->delete();

        return $this->successResponse([], 'Expense deleted.');
    }
}
