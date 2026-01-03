<?php

namespace App\Services;

use App\Models\Budget;
use App\Repositories\BudgetRepository;
use Illuminate\Support\Facades\DB;

class BudgetService extends BaseService
{
    public function __construct(BudgetRepository $repository)
    {
        parent::__construct($repository);
    }

    public function createBudget(array $attributes, array $items, int $userId): Budget
    {
        return DB::transaction(function () use ($attributes, $items, $userId) {
            $attributes['user_id'] = $userId;
            $attributes['total_amount'] = $this->sumAllocations($items);

            /** @var Budget $budget */
            $budget = $this->repository->create($attributes);

            $this->syncItems($budget, $items);

            return $budget->load(['department', 'items.chartOfAccount', 'user']);
        });
    }

    public function updateBudget(Budget $budget, array $attributes, ?array $items = null): Budget
    {
        return DB::transaction(function () use ($budget, $attributes, $items) {
            if ($items !== null) {
                $attributes['total_amount'] = $this->sumAllocations($items);
            }

            $updated = $this->repository->update($budget, $attributes);

            if ($items !== null) {
                $this->syncItems($updated, $items);
            }

            return $updated->load(['department', 'items.chartOfAccount', 'user']);
        });
    }

    protected function syncItems(Budget $budget, array $items): void
    {
        $budget->items()->delete();

        $budget->items()->createMany(array_map(fn ($item) => [
            'chart_of_account_id' => $item['chart_of_account_id'],
            'allocated_amount' => $item['allocated_amount'],
            'notes' => $item['notes'] ?? null,
        ], $items));
    }

    protected function sumAllocations(array $items): float
    {
        return array_reduce($items, fn ($carry, $item) => $carry + (float) ($item['allocated_amount'] ?? 0), 0.0);
    }
}
