<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreCompanyProfileRequest;
use App\Http\Requests\UpdateCompanyProfileRequest;
use App\Models\CompanyProfile;
use App\Repositories\CompanyProfileRepository;
use App\Services\CompanyProfileService;
use function App\Helpers\logActivity;

class CompanyProfileController extends ApiController
{
    public function __construct(
        private CompanyProfileService $service,
        private CompanyProfileRepository $repository
    ) {
        $this->authorizeResource(CompanyProfile::class, 'company_profile');
    }

    public function index()
    {
        $this->authorize('viewAny', CompanyProfile::class);

        return $this->successResponse($this->repository->all());
    }

    public function store(StoreCompanyProfileRequest $request)
    {
        $profile = $this->service->create($request->validated());
        logActivity('company_profile.created', CompanyProfile::class, $profile->id);

        return $this->createdResponse($profile);
    }

    public function show(CompanyProfile $company_profile)
    {
        return $this->successResponse($company_profile);
    }

    public function update(UpdateCompanyProfileRequest $request, CompanyProfile $company_profile)
    {
        $updated = $this->service->update($company_profile, $request->validated());
        logActivity('company_profile.updated', CompanyProfile::class, $updated->id);

        return $this->successResponse($updated);
    }

    public function destroy(CompanyProfile $company_profile)
    {
        logActivity('company_profile.deleted', CompanyProfile::class, $company_profile->id);
        $company_profile->delete();

        return $this->successResponse([], 'Company profile deleted.');
    }
}
