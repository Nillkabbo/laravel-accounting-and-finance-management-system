<?php

namespace App\Repositories;

use App\Models\PayrollItem;

class PayrollItemRepository extends BaseRepository
{
    public function __construct(PayrollItem $model)
    {
        parent::__construct($model);
    }
}
