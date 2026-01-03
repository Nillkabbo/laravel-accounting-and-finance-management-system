<?php

namespace App\Http\Livewire\Expense;

use App\Models\Department;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Support\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class ExpenseList extends Component
{
    use WithPagination;

    public ?string $from = null;
    public ?string $to = null;
    public ?int $categoryId = null;
    public ?int $departmentId = null;
    public ?string $status = null;
    public int $perPage = 12;

    protected $queryString = [
        'from' => ['except' => ''],
        'to' => ['except' => ''],
        'categoryId' => ['except' => ''],
        'departmentId' => ['except' => ''],
        'status' => ['except' => ''],
        'perPage' => ['except' => 12],
    ];

    public function updating($name, $value): void
    {
        if (in_array($name, ['from', 'to', 'categoryId', 'departmentId', 'status'], true)) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $query = Expense::with(['category', 'department', 'user'])->latest('date');

        if ($this->from) {
            $query->whereDate('date', '>=', Carbon::parse($this->from));
        }

        if ($this->to) {
            $query->whereDate('date', '<=', Carbon::parse($this->to));
        }

        if ($this->categoryId) {
            $query->where('category_id', $this->categoryId);
        }

        if ($this->departmentId) {
            $query->where('department_id', $this->departmentId);
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        return view('livewire.expense.list', [
            'expenses' => $query->paginate($this->perPage),
            'categories' => ExpenseCategory::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
        ]);
    }
}
