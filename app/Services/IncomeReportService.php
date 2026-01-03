<?php

namespace App\Services;

use App\Models\Income;
use App\Repositories\IncomeRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class IncomeReportService
{
    public function __construct(private IncomeRepository $repository)
    {
    }

    public function report(array $filters = []): array
    {
        $incomes = $this->getIncomes($filters);

        return [
            'monthly' => $this->monthly($incomes),
            'yearly' => $this->yearly($incomes),
            'by_category' => $this->byCategory($incomes),
            'by_source' => $this->bySource($incomes),
        ];
    }

    protected function getIncomes(array $filters): Collection
    {
        $query = $this->repository->query()->with(['category', 'source']);

        $this->applyDateFilters($query, $filters);

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (!empty($filters['source_id'])) {
            $query->where('source_id', $filters['source_id']);
        }

        return $query->get();
    }

    protected function applyDateFilters(Builder $query, array $filters): void
    {
        if (!empty($filters['from'])) {
            $query->whereDate('date', '>=', $filters['from']);
        }

        if (!empty($filters['to'])) {
            $query->whereDate('date', '<=', $filters['to']);
        }
    }

    protected function monthly(Collection $incomes): array
    {
        return $this->aggregateByPeriod($incomes, 'Y-m', 'period');
    }

    protected function yearly(Collection $incomes): array
    {
        return $this->aggregateByPeriod($incomes, 'Y', 'year');
    }

    protected function aggregateByPeriod(Collection $incomes, string $format, string $keyName): array
    {
        return $incomes
            ->groupBy(fn (Income $income) => $income->date->format($format))
            ->sortKeys()
            ->map(fn (Collection $group, string $key) => [
                $keyName => $key,
                'total' => (float) $group->sum('amount'),
            ])
            ->values()
            ->toArray();
    }

    protected function byCategory(Collection $incomes): array
    {
        $grouped = $incomes->groupBy(fn (Income $income) => $income->category?->id);

        return $this->mapAggregatedGroups($grouped, fn (Collection $group, $categoryId) => [
            'category_id' => (int) $categoryId,
            'category' => $group->first()->category->name ?? 'Unknown',
        ]);
    }

    protected function bySource(Collection $incomes): array
    {
        $grouped = $incomes->groupBy(fn (Income $income) => $income->source?->id);

        return $this->mapAggregatedGroups($grouped, fn (Collection $group, $sourceId) => [
            'source_id' => (int) $sourceId,
            'source' => $group->first()->source->name ?? 'Unknown',
        ]);
    }

    protected function mapAggregatedGroups(Collection $groups, callable $transform): array
    {
        return $groups
            ->filter(fn (Collection $group, $key) => $key !== null)
            ->sortByDesc(fn (Collection $group) => $group->sum('amount'))
            ->map(fn (Collection $group, $key) => array_merge(
                $transform($group, $key),
                ['total' => (float) $group->sum('amount')]
            ))
            ->values()
            ->toArray();
    }
}
