<?php

namespace App\Http\Controllers\Api;

use App\Services\DashboardService;

class DashboardController extends ApiController
{
    public function __construct(private DashboardService $service)
    {
    }

    public function summary()
    {
        return $this->successResponse($this->service->summary());
    }

    public function cashFlow()
    {
        return $this->successResponse($this->service->cashFlow());
    }

    public function expenseVsBudget()
    {
        return $this->successResponse($this->service->expenseVsBudget());
    }

    public function recentActivities()
    {
        return $this->successResponse($this->service->recentActivities());
    }
}
