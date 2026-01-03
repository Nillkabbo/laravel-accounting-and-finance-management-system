<?php

namespace App\Repositories;

use App\Models\SalaryStructure;

class SalaryStructureRepository extends BaseRepository
{
    public function __construct(SalaryStructure $model)
    {
        parent::__construct($model);
    }
}
