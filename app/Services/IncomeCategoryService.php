<?php

namespace App\Services;

use App\Repositories\IncomeCategoryRepository;

class IncomeCategoryService extends BaseService
{
    public function __construct(IncomeCategoryRepository $repository)
    {
        parent::__construct($repository);
    }
}
