<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreBudgetRequest;
use App\Http\Requests\UpdateBudgetRequest;
use App\Models\Budget;
use App\Repositories\BudgetRepository;
use App\Services\BudgetService;
use Illuminate\Http\Request;
use function App\Helpers\logActivity;

class BudgetController extends ApiController
{
    public function __construct(
        private BudgetService $service,
        private BudgetRepository $repository
    ) {
        $this->authorizeResource(Budget::class, 'budget');
    }

    public function index(Request $request)
    {
        $budgets = $this->repository->filter($request->only([
            'department_id',
            'period_month',
            'period_year',
            'status',
            'name',
        ]))
            ->with(['department', 'items.chartOfAccount', 'user'])
            ->latest('period_year')
            ->latest('period_month')
            ->paginate(15);

        return $this->successResponse($budgets);
    }

    public function store(StoreBudgetRequest $request)
    {
        $payload = $request->validated();
        $items = $payload['items'];
        unset($payload['items']);

        $budget = $this->service->createBudget($payload, $items, $request->user()->id);
        logActivity('budget.created', Budget::class, $budget->id);

        return $this->createdResponse($budget);
    }

    public function show(Budget $budget)
    {
        return $this->successResponse($budget->load(['department', 'items.chartOfAccount', 'user']));
    }

    public function update(UpdateBudgetRequest $request, Budget $budget)
    {
        $data = $request->validated();
        $items = $data['items'] ?? null;
        unset($data['items']);

        $updated = $this->service->updateBudget($budget, $data, $items);
        logActivity('budget.updated', Budget::class, $updated->id);

        return $this->successResponse($updated);
    }

    public function destroy(Budget $budget)
    {
        logActivity('budget.deleted', Budget::class, $budget->id);
        $budget->delete();

        return $this->successResponse([], 'Budget deleted.');
    }
}
