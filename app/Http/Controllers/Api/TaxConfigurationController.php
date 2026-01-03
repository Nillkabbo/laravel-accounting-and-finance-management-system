<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreTaxConfigurationRequest;
use App\Http\Requests\UpdateTaxConfigurationRequest;
use App\Models\TaxConfiguration;
use App\Repositories\TaxConfigurationRepository;
use App\Services\TaxConfigurationService;
use function App\Helpers\logActivity;

class TaxConfigurationController extends ApiController
{
    public function __construct(
        private TaxConfigurationService $service,
        private TaxConfigurationRepository $repository
    ) {
        $this->authorizeResource(TaxConfiguration::class, 'tax_configuration');
    }

    public function index()
    {
        $this->authorize('viewAny', TaxConfiguration::class);

        return $this->successResponse($this->repository->all());
    }

    public function store(StoreTaxConfigurationRequest $request)
    {
        $config = $this->service->create($request->validated());
        logActivity('tax_configuration.created', TaxConfiguration::class, $config->id);

        return $this->createdResponse($config);
    }

    public function show(TaxConfiguration $tax_configuration)
    {
        return $this->successResponse($tax_configuration);
    }

    public function update(UpdateTaxConfigurationRequest $request, TaxConfiguration $tax_configuration)
    {
        $updated = $this->service->update($tax_configuration, $request->validated());
        logActivity('tax_configuration.updated', TaxConfiguration::class, $updated->id);

        return $this->successResponse($updated);
    }

    public function destroy(TaxConfiguration $tax_configuration)
    {
        logActivity('tax_configuration.deleted', TaxConfiguration::class, $tax_configuration->id);
        $tax_configuration->delete();

        return $this->successResponse([], 'Tax configuration deleted.');
    }
}
