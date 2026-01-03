<?php

namespace App\Services;

use App\Models\CompanyProfile;
use App\Repositories\CompanyProfileRepository;

class CompanyProfileService extends BaseService
{
    public function __construct(CompanyProfileRepository $repository)
    {
        parent::__construct($repository);
    }

    public function latestProfile(): CompanyProfile|null
    {
        return $this->repository->query()->latest('updated_at')->first();
    }
}
