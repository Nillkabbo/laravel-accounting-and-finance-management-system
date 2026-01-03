<?php

namespace App\Services;

use App\Events\IncomeCreated;
use App\Models\Income;
use App\Repositories\IncomeRepository;
use Illuminate\Support\Facades\Auth;

class IncomeService extends BaseService
{
    public function __construct(IncomeRepository $repository)
    {
        parent::__construct($repository);
    }

    public function createWithUser(array $attributes): Income
    {
        $attributes['user_id'] = Auth::id();
        $income = $this->repository->create($attributes);

        event(new IncomeCreated($income));

        return $income;
    }

    public function updateIncome(Income $income, array $attributes): Income
    {
        return $this->repository->update($income, $attributes);
    }

    public function filter(array $filters)
    {
        return $this->repository->filter($filters);
    }
}
