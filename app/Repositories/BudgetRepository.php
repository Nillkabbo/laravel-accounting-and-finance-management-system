<?php

namespace App\Repositories;

use App\Models\Budget;

class BudgetRepository extends BaseRepository
{
    public function __construct(Budget $model)
    {
        parent::__construct($model);
    }

    public function filter(array $filters)
    {
        $query = $this->query();

        if (!empty($filters['department_id'])) {
            $query->where('department_id', $filters['department_id']);
        }

        if (!empty($filters['period_month'])) {
            $query->where('period_month', $filters['period_month']);
        }

        if (!empty($filters['period_year'])) {
            $query->where('period_year', $filters['period_year']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['name'])) {
            $query->where('name', 'like', '%'.$filters['name'].'%');
        }

        return $query;
    }
}
