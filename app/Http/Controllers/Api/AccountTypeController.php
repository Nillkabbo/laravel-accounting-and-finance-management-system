<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreAccountTypeRequest;
use App\Http\Requests\UpdateAccountTypeRequest;
use App\Models\AccountType;
use App\Repositories\AccountTypeRepository;
use App\Services\AccountTypeService;
use function App\Helpers\logActivity;

class AccountTypeController extends ApiController
{
    public function __construct(
        private AccountTypeService $service,
        private AccountTypeRepository $repository
    ) {
        $this->authorizeResource(AccountType::class, 'account_type');
    }

    public function index()
    {
        $this->authorize('viewAny', AccountType::class);

        return $this->successResponse($this->service->all());
    }

    public function store(StoreAccountTypeRequest $request)
    {
        $accountType = $this->service->create($request->validated());
        logActivity('account_type.created', AccountType::class, $accountType->id);

        return $this->createdResponse($accountType);
    }

    public function show(AccountType $account_type)
    {
        return $this->successResponse($account_type);
    }

    public function update(UpdateAccountTypeRequest $request, AccountType $account_type)
    {
        $accountType = $this->service->update($account_type, $request->validated());
        logActivity('account_type.updated', AccountType::class, $accountType->id);

        return $this->successResponse($accountType);
    }

    public function destroy(AccountType $account_type)
    {
        logActivity('account_type.deleted', AccountType::class, $account_type->id);
        $this->service->delete($account_type);

        return $this->successResponse([], 'Account type deleted.');
    }
}
