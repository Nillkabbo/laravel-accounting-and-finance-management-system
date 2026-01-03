<?php

namespace App\Services;

use App\Events\ExpenseCreated;
use App\Models\Expense;
use App\Repositories\ExpenseRepository;
use Illuminate\Support\Facades\Auth;

class ExpenseService extends BaseService
{
    public function __construct(ExpenseRepository $repository)
    {
        parent::__construct($repository);
    }

    public function createWithUser(array $attributes): Expense
    {
        $attributes['user_id'] = Auth::id();
        $expense = $this->repository->create($attributes);

        event(new ExpenseCreated($expense));

        return $expense;
    }

    public function updateExpense(Expense $expense, array $attributes): Expense
    {
        return $this->repository->update($expense, $attributes);
    }

    public function filter(array $filters)
    {
        return $this->repository->filter($filters);
    }
}
