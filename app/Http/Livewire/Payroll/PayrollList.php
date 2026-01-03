<?php

namespace App\Http\Livewire\Payroll;

use App\Models\Employee;
use App\Models\Payroll;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;
use Livewire\WithPagination;

class PayrollList extends Component
{
    use WithPagination;

    public ?int $periodMonth = null;
    public ?int $periodYear = null;
    public ?int $employeeId = null;
    public ?string $status = null;
    public int $perPage = 10;

    protected $queryString = [
        'periodMonth' => ['except' => ''],
        'periodYear' => ['except' => ''],
        'employeeId' => ['except' => ''],
        'status' => ['except' => ''],
    ];

    public function updating($name): void
    {
        $this->resetPage();
    }

    public function render()
    {
        if (! Schema::hasTable((new Payroll)->getTable())) {
            $payrolls = $this->emptyPaginator();
        } else {
            $query = Payroll::with('employee.user')
                ->orderByDesc('period_year')
                ->orderByDesc('period_month');

            if ($this->periodYear) {
                $query->where('period_year', $this->periodYear);
            }

            if ($this->periodMonth) {
                $query->where('period_month', $this->periodMonth);
            }

            if ($this->employeeId) {
                $query->where('employee_id', $this->employeeId);
            }

            if ($this->status) {
                $query->where('status', $this->status);
            }

            $payrolls = $query->paginate($this->perPage);
        }

        return view('livewire.payroll.list', [
            'payrolls' => $payrolls,
            'employees' => Employee::with('user')->orderBy('employee_id')->get(),
        ]);
    }

    protected function emptyPaginator(): LengthAwarePaginator
    {
        return new LengthAwarePaginator([], 0, $this->perPage);
    }
}
