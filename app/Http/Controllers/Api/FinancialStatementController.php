<?php

namespace App\Http\Controllers\Api;

use App\Services\FinancialStatementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FinancialStatementController extends ApiController
{
    private array $allowedRoles = ['super-admin', 'admin', 'accountant'];

    public function __construct(private FinancialStatementService $service)
    {
    }

    public function profitLoss(Request $request): JsonResponse
    {
        $this->ensureAccess();

        $statement = $this->service->profitLoss(
            $request->query('from'),
            $request->query('to')
        );

        return $this->successResponse($statement);
    }

    public function balanceSheet(Request $request): JsonResponse
    {
        $this->ensureAccess();

        $statement = $this->service->balanceSheet($request->query('date'));

        return $this->successResponse($statement);
    }

    private function ensureAccess(): void
    {
        $user = request()->user();

        if (! $user || ! $user->hasRole($this->allowedRoles)) {
            abort(403, 'Forbidden');
        }
    }
}
