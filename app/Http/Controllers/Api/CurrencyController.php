<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreCurrencyRequest;
use App\Http\Requests\UpdateCurrencyRequest;
use App\Models\Currency;
use App\Repositories\CurrencyRepository;
use App\Services\CurrencyService;
use function App\Helpers\logActivity;

class CurrencyController extends ApiController
{
    public function __construct(
        private CurrencyService $service,
        private CurrencyRepository $repository
    ) {
        $this->authorizeResource(Currency::class, 'currency');
    }

    public function index()
    {
        $this->authorize('viewAny', Currency::class);

        return $this->successResponse($this->repository->all());
    }

    public function store(StoreCurrencyRequest $request)
    {
        $payload = $request->validated();
        $currency = $this->service->create($payload);
        logActivity('currency.created', Currency::class, $currency->id);

        return $this->createdResponse($currency);
    }

    public function show(Currency $currency)
    {
        return $this->successResponse($currency);
    }

    public function update(UpdateCurrencyRequest $request, Currency $currency)
    {
        $updated = $this->service->update($currency, $request->validated());
        logActivity('currency.updated', Currency::class, $updated->id);

        return $this->successResponse($updated);
    }

    public function destroy(Currency $currency)
    {
        logActivity('currency.deleted', Currency::class, $currency->id);
        $currency->delete();

        return $this->successResponse([], 'Currency deleted.');
    }
}
