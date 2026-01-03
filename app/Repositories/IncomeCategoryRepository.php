<?php

namespace App\Repositories;

use App\Models\IncomeCategory;

class IncomeCategoryRepository extends BaseRepository
{
    public function __construct(IncomeCategory $model)
    {
        parent::__construct($model);
    }
}
