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

    // CRUD State
    public bool $showModal = false;
    public ?int $budgetId = null;
    public $name;
    public $total_amount;
    // departmentId, periodMonth, periodYear, status already exist as filters, but I need separate inputs for CRUD to avoid updating filter when typing in modal.
    // Actually, widespread convention is to reuse if it binds, but here filters are nullable ?int vs required in form. 
    // I will use distinct properties for the form to be safe:
    public $formSection = [
        'name' => '',
        'department_id' => null,
        'period_month' => null,
        'period_year' => null,
        'total_amount' => 0,
        'status' => 'planned',
        'notes' => '',
    ];

    protected function rules()
    {
        return [
            'formSection.name' => 'required|string|max:255',
            'formSection.department_id' => 'required|exists:departments,id',
            'formSection.period_month' => 'required|integer|min:1|max:12',
            'formSection.period_year' => 'required|integer|min:2020|max:2030',
            'formSection.total_amount' => 'required|numeric|min:0',
            'formSection.status' => 'required|in:planned,approved,rejected',
            'formSection.notes' => 'nullable|string',
        ];
    }

    public function create()
    {
        $this->reset('formSection', 'budgetId');
        $this->formSection['period_month'] = now()->month;
        $this->formSection['period_year'] = now()->year;
        $this->formSection['status'] = 'planned';
        $this->showModal = true;
    }

    public function edit($id)
    {
        $budget = \App\Models\Budget::findOrFail($id);
        $this->budgetId = $id;
        $this->formSection = [
            'name' => $budget->name,
            'department_id' => $budget->department_id,
            'period_month' => $budget->period_month,
            'period_year' => $budget->period_year,
            'total_amount' => $budget->total_amount,
            'status' => $budget->status,
            'notes' => $budget->notes,
        ];
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->formSection['name'],
            'department_id' => $this->formSection['department_id'],
            'period_month' => $this->formSection['period_month'],
            'period_year' => $this->formSection['period_year'],
            'total_amount' => $this->formSection['total_amount'],
            'status' => $this->formSection['status'],
            'notes' => $this->formSection['notes'],
            'user_id' => auth()->id() ?? 1,
        ];

        if ($this->budgetId) {
            $budget = \App\Models\Budget::findOrFail($this->budgetId);
            $budget->update($data);
        } else {
            \App\Models\Budget::create($data);
        }

        $this->showModal = false;
        $this->reset('formSection', 'budgetId');
        $this->dispatch('budgetSaved');
    }

    public function delete($id)
    {
        \App\Models\Budget::findOrFail($id)->delete();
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
