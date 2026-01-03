<?php

namespace App\Repositories;

use App\Models\AccountType;

class AccountTypeRepository extends BaseRepository
{
    public function __construct(AccountType $model)
    {
        parent::__construct($model);
    }
}
