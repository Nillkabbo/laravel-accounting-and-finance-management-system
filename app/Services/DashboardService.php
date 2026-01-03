<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardService
{
    public function summary(): array
    {
        return [
            'today' => $this->aggregateByPeriod('day'),
            'monthly' => $this->aggregateByPeriod('month'),
            'yearly' => $this->aggregateByPeriod('year'),
        ];
    }

    public function cashFlow(): array
    {
        return [
            'monthly' => $this->netMovement('month'),
            'yearly' => $this->netMovement('year'),
        ];
    }

    public function expenseVsBudget(): array
    {
        return [
            'budgeted' => 0,
            'spent' => 0,
            'variance' => 0,
        ];
    }

    public function recentActivities(int $limit = 20): array
    {
        if (!Schema::hasTable('activity_logs')) {
            return [];
        }

        return DB::table('activity_logs')
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get()
            ->map(fn ($record) => (array) $record)
            ->toArray();
    }

    protected function aggregateByPeriod(string $period): array
    {
        $now = Carbon::now();

        return [
            'income' => $this->sumIncomes($now, $period),
            'expense' => $this->sumExpenses($now, $period),
            'profit' => $this->sumIncomes($now, $period) - $this->sumExpenses($now, $period),
        ];
    }

    protected function netMovement(string $period): float
    {
        return $this->sumIncomes(Carbon::now(), $period) - $this->sumExpenses(Carbon::now(), $period);
    }

    protected function sumIncomes(Carbon $now, string $period): float
    {
        return $this->sumByTable('incomes', 'amount', $now, $period);
    }

    protected function sumExpenses(Carbon $now, string $period): float
    {
        return $this->sumByTable('expenses', 'amount', $now, $period);
    }

    protected function sumByTable(string $table, string $column, Carbon $now, string $period): float
    {
        if (!Schema::hasTable($table)) {
            return 0;
        }

        $query = DB::table($table);

        $query->whereYear('date', $now->year);

        if ($period === 'month') {
            $query->whereMonth('date', $now->month);
        } elseif ($period === 'day') {
            $query->whereDate('date', $now->toDateString());
        }

        return (float) $query->sum($column);
    }
}
