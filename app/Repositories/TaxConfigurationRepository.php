<?php

namespace App\Repositories;

use App\Models\TaxConfiguration;

class TaxConfigurationRepository extends BaseRepository
{
    public function __construct(TaxConfiguration $model)
    {
        parent::__construct($model);
    }
}
