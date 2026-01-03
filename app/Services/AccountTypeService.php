<?php

namespace App\Services;

use App\Repositories\AccountTypeRepository;

class AccountTypeService extends BaseService
{
    public function __construct(AccountTypeRepository $repository)
    {
        parent::__construct($repository);
    }
}
