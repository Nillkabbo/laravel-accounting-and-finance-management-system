<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreChartOfAccountRequest;
use App\Http\Requests\UpdateChartOfAccountRequest;
use App\Models\ChartOfAccount;
use App\Repositories\ChartOfAccountRepository;
use App\Services\ChartOfAccountService;
use function App\Helpers\logActivity;

class ChartOfAccountController extends ApiController
{
    public function __construct(
        private ChartOfAccountService $service,
        private ChartOfAccountRepository $repository
    ) {
        $this->authorizeResource(ChartOfAccount::class, 'chart_of_account');
    }

    public function index()
    {
        $this->authorize('viewAny', ChartOfAccount::class);

        return $this->successResponse($this->service->listWithRelations());
    }

    public function store(StoreChartOfAccountRequest $request)
    {
        $account = $this->service->create($request->validated());
        logActivity('chart_of_account.created', ChartOfAccount::class, $account->id);

        return $this->createdResponse($account->load(['accountType', 'parent']));
    }

    public function show(ChartOfAccount $chart_of_account)
    {
        return $this->successResponse(
            $chart_of_account->load(['accountType', 'parent'])
        );
    }

    public function update(UpdateChartOfAccountRequest $request, ChartOfAccount $chart_of_account)
    {
        $account = $this->service->update($chart_of_account, $request->validated());
        logActivity('chart_of_account.updated', ChartOfAccount::class, $account->id);

        return $this->successResponse($account->load(['accountType', 'parent']));
    }

    public function destroy(ChartOfAccount $chart_of_account)
    {
        logActivity('chart_of_account.deleted', ChartOfAccount::class, $chart_of_account->id);
        $this->service->delete($chart_of_account);

        return $this->successResponse([], 'Chart of account deleted.');
    }
}
