<?php

namespace App\Repositories;

use App\Models\IncomeSource;

class IncomeSourceRepository extends BaseRepository
{
    public function __construct(IncomeSource $model)
    {
        parent::__construct($model);
    }
}
