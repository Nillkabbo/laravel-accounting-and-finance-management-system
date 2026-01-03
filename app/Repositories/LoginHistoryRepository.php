<?php

namespace App\Repositories;

use App\Models\LoginHistory;

class LoginHistoryRepository extends BaseRepository
{
    public function __construct(LoginHistory $model)
    {
        parent::__construct($model);
    }
}
