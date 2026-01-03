<?php

namespace App\Repositories;

use App\Models\ExpenseApproval;

class ExpenseApprovalRepository extends BaseRepository
{
    public function __construct(ExpenseApproval $model)
    {
        parent::__construct($model);
    }
}
