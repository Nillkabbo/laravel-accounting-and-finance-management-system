<?php

namespace App\Http\Controllers\Api;

use App\Models\Budget;
use App\Services\BudgetAlertService;
use App\Services\BudgetComparisonService;
use function App\Helpers\logActivity;

class BudgetComparisonController extends ApiController
{
    public function __construct(
        private BudgetComparisonService $comparisonService,
        private BudgetAlertService $alertService
    ) {
    }

    public function show(Budget $budget)
    {
        $this->authorize('view', $budget);
        logActivity('budget.comparison.view', Budget::class, $budget->id);

        return $this->successResponse($this->comparisonService->compareBudget($budget));
    }

    public function alerts()
    {
        $this->authorize('viewAny', Budget::class);
        logActivity('budget.alerts.view', Budget::class, null);

        $alerts = $this->alertService->recentAlerts();

        return $this->successResponse($alerts);
    }
}
