<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreIncomeRequest;
use App\Http\Requests\UpdateIncomeRequest;
use App\Models\Income;
use App\Repositories\IncomeRepository;
use App\Services\IncomeService;
use function App\Helpers\logActivity;

class IncomeController extends ApiController
{
    public function __construct(
        private IncomeService $service,
        private IncomeRepository $repository
    ) {
        $this->authorizeResource(Income::class, 'income');
    }

    public function index()
    {
        $this->authorize('viewAny', Income::class);

        $incomes = $this->service->filter(request()->only(['category_id', 'source_id', 'from', 'to']))
            ->orderByDesc('date')
            ->paginate(15);

        return $this->successResponse($incomes);
    }

    public function store(StoreIncomeRequest $request)
    {
        $income = $this->service->createWithUser($request->validated());
        logActivity('income.created', Income::class, $income->id);

        return $this->createdResponse($income);
    }

    public function show(Income $income)
    {
        return $this->successResponse($income);
    }

    public function update(UpdateIncomeRequest $request, Income $income)
    {
        $updated = $this->service->updateIncome($income, $request->validated());
        logActivity('income.updated', Income::class, $updated->id);

        return $this->successResponse($updated);
    }

    public function destroy(Income $income)
    {
        logActivity('income.deleted', Income::class, $income->id);
        $income->delete();

        return $this->successResponse([], 'Income deleted.');
    }
}
