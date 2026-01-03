<?php

namespace App\Services;

use App\Repositories\IncomeSourceRepository;

class IncomeSourceService extends BaseService
{
    public function __construct(IncomeSourceRepository $repository)
    {
        parent::__construct($repository);
    }
}
