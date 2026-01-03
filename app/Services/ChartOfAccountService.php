<?php

namespace App\Services;

use App\Repositories\ChartOfAccountRepository;
use Illuminate\Support\Collection;

class ChartOfAccountService extends BaseService
{
    public function __construct(ChartOfAccountRepository $repository)
    {
        parent::__construct($repository);
    }

    public function listWithRelations(): Collection
    {
        return $this->repository->allWithRelations();
    }
}
