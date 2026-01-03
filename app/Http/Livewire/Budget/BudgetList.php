<?php

namespace App\Http\Livewire\Budget;

use App\Models\Department;
use App\Repositories\BudgetRepository;
use App\Services\BudgetAlertService;
use App\Services\BudgetComparisonService;
use Livewire\Component;
use Livewire\WithPagination;

class BudgetList extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'tailwind';

    public ?int $departmentId = null;
    public ?int $periodMonth = null;
    public ?int $periodYear = null;
    public ?string $status = null;
    public string $search = '';
    public int $perPage = 10;

    protected BudgetRepository $repository;
    protected BudgetComparisonService $comparisonService;
    protected BudgetAlertService $alertService;

    public function mount(
        BudgetRepository $repository,
        BudgetComparisonService $comparisonService,
        BudgetAlertService $alertService
    ): void {
        $this->repository = $repository;
        $this->comparisonService = $comparisonService;
        $this->alertService = $alertService;
        $this->periodMonth = now()->month;
        $this->periodYear = now()->year;
    }

    public function updating($name): void
    {
        if (in_array($name, ['departmentId', 'periodMonth', 'periodYear', 'status', 'search', 'perPage'], true)) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $filters = $this->cleanFilters();

        $budgets = $this->repository->filter($filters)
            ->with(['department', 'items.chartOfAccount'])
            ->when($this->search, fn ($query) => $query->where('name', 'like', '%'.$this->search.'%'))
            ->orderByDesc('period_year')
            ->orderByDesc('period_month')
            ->paginate($this->perPage);

        $comparisons = collect($budgets->items())
            ->mapWithKeys(fn ($budget) => [$budget->id => $this->comparisonService->compareBudget($budget)]);
        $alerts = $this->alertService->recentAlerts(5);
        $departments = Department::orderBy('name')->get();

        return view('livewire.budget.list', [
            'budgets' => $budgets,
            'comparisons' => $comparisons,
            'alerts' => $alerts,
            'departments' => $departments,
        ]);
    }

    protected function cleanFilters(): array
    {
        return array_filter([
            'department_id' => $this->departmentId,
            'period_month' => $this->periodMonth,
            'period_year' => $this->periodYear,
            'status' => $this->status,
        ], fn ($value) => $value !== null && $value !== '');
    }
}
