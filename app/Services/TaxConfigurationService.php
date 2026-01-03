<?php

namespace App\Services;

use App\Repositories\TaxConfigurationRepository;

class TaxConfigurationService extends BaseService
{
    public function __construct(TaxConfigurationRepository $repository)
    {
        parent::__construct($repository);
    }
}
