<?php

namespace App\Repositories;

use App\Models\GeneralLedger;

class GeneralLedgerRepository extends BaseRepository
{
    public function __construct(GeneralLedger $model)
    {
        parent::__construct($model);
    }
}
