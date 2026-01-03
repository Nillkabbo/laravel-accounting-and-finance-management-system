<?php

namespace App\Http\Livewire\Reports;

use App\Http\Livewire\Reports\Concerns\ExportableReport;
use App\Models\IncomeCategory;
use App\Models\IncomeSource;
use App\Services\IncomeReportService;
use Livewire\Component;

class IncomeReport extends Component
{
    public ?string $from = null;
    public ?string $to = null;
    public ?int $categoryId = null;
    public ?int $sourceId = null;
    public int $perPage = 12;

    use ExportableReport;

    protected ?IncomeReportService $reportService = null;

    public function mount(IncomeReportService $reportService): void
    {
        $this->reportService = $reportService;
    }

    public function render()
    {
        $filters = $this->cleanFilters();
        $service = $this->reportService ??= app(IncomeReportService::class);
        $report = $service->report($filters);

        return view('livewire.reports.income-report', [
            'filters' => $filters,
            'monthly' => $report['monthly'],
            'yearly' => $report['yearly'],
            'byCategory' => $report['by_category'],
            'bySource' => $report['by_source'],
            'categories' => IncomeCategory::orderBy('name')->get(),
            'sources' => IncomeSource::orderBy('name')->get(),
        ]);
    }

    protected function cleanFilters(): array
    {
        return array_filter([
            'from' => $this->from,
            'to' => $this->to,
            'category_id' => $this->categoryId,
            'source_id' => $this->sourceId,
        ], fn ($value) => $value !== null && $value !== '');
    }

    protected function reportType(): string
    {
        return 'income';
    }
}
