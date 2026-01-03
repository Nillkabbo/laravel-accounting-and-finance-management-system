<?php

namespace App\Repositories;

use App\Models\BudgetAlert;

class BudgetAlertRepository extends BaseRepository
{
    public function __construct(BudgetAlert $model)
    {
        parent::__construct($model);
    }
}
