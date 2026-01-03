<?php

namespace App\Repositories;

use App\Models\DataChangeLog;

class DataChangeLogRepository extends BaseRepository
{
    public function __construct(DataChangeLog $model)
    {
        parent::__construct($model);
    }
}
