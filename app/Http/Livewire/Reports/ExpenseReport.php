<?php

namespace App\Http\Livewire\Reports;

use App\Http\Livewire\Reports\Concerns\ExportableReport;
use App\Models\Department;
use App\Services\ReportService;
use Illuminate\Support\Collection;
use Livewire\Component;

class ExpenseReport extends Component
{
    public ?string $from = null;
    public ?string $to = null;
    public ?int $categoryId = null;
    public ?int $departmentId = null;
    public ?string $status = null;

    use ExportableReport;

    protected ?ReportService $service = null;

    public function mount(ReportService $service): void
    {
        $this->service = $service;
    }

    public function render()
    {
        $filters = $this->cleanFilters();
        $service = $this->service ??= app(ReportService::class);
        $report = $service->expenseReport($filters);

        return view('livewire.reports.expense-report', [
            'monthly' => collect($report['monthly'] ?? []),
            'yearly' => collect($report['yearly'] ?? []),
            'byCategory' => collect($report['by_category'] ?? []),
            'byDepartment' => collect($report['by_department'] ?? []),
            'byStatus' => collect($report['by_status'] ?? []),
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    protected function cleanFilters(): array
    {
        return array_filter([
            'from' => $this->from,
            'to' => $this->to,
            'category_id' => $this->categoryId,
            'department_id' => $this->departmentId,
            'status' => $this->status,
        ], fn ($value) => $value !== null && $value !== '');
    }

    protected function reportType(): string
    {
        return 'expense';
    }
}
