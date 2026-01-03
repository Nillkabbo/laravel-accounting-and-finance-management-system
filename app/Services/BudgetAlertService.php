<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\BudgetAlert;
use App\Repositories\BudgetAlertRepository;

class BudgetAlertService extends BaseService
{
    public function __construct(
        BudgetAlertRepository $repository,
        private BudgetComparisonService $comparisonService
    ) {
        parent::__construct($repository);
    }

    /**
     * Evaluate the budget items and persist alerts.
     *
     * @return BudgetAlert[]
     */
    public function evaluateBudget(Budget $budget): array
    {
        $comparisons = $this->comparisonService->compareBudget($budget);
        $alerts = [];

        foreach ($comparisons['items'] as $item) {
            $status = $item['variance'] > 0 ? BudgetAlert::STATUS_OPEN : BudgetAlert::STATUS_RESOLVED;
            $attributes = [
                'budget_id' => $budget->id,
                'budget_item_id' => $item['id'],
            ];
            $values = [
                'actual_amount' => $item['actual_amount'],
                'budgeted_amount' => $item['allocated_amount'],
                'variance' => $item['variance'],
                'status' => $status,
            ];

            $alert = $this->repository->query()->firstWhere($attributes);

            if ($alert) {
                $alert = $this->repository->update($alert, $values);
            } else {
                $alert = $this->repository->create(array_merge($attributes, $values));
            }

            $alerts[] = $alert->load(['budget', 'budgetItem.chartOfAccount']);
        }

        return $alerts;
    }

    public function recentAlerts(int $limit = 20)
    {
        return $this->repository->query()
            ->with(['budget', 'budgetItem.chartOfAccount'])
            ->latest()
            ->limit($limit)
            ->get();
    }
}
