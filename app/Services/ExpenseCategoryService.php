<?php

namespace App\Services;

use App\Repositories\ExpenseCategoryRepository;

class ExpenseCategoryService extends BaseService
{
    public function __construct(ExpenseCategoryRepository $repository)
    {
        parent::__construct($repository);
    }
}
