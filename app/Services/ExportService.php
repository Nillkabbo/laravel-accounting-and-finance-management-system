<?php

namespace App\Services;

use App\Exports\ArrayExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Maatwebsite\Excel\Facades\Excel;

class ExportService
{
    public function __construct(private ReportService $reportService)
    {
    }

    /**
     * Generate an export file and return the storage path.
     */
    public function generateExport(string $type, array $filters, string $format, ?int $requestedBy = null): string
    {
        $payload = $this->resolveReport($type, $filters);
        $rows = $this->rowsFromPayload($payload);

        $extension = $format === 'excel' ? 'xlsx' : 'pdf';
        $filename = sprintf('%s-%s.%s', $type, now()->format('Ymd_His'), $extension);
        $path = "exports/{$filename}";

        Storage::makeDirectory('exports');

        if ($format === 'excel') {
            Excel::store(new ArrayExport($rows), $path);
        } elseif ($format === 'pdf') {
            $title = Str::headline($type) . ' Export';
            Pdf::loadView('exports.report', [
                'rows' => $rows,
                'filters' => $filters,
                'title' => $title,
            ])->save(storage_path("app/{$path}"));
        } else {
            throw new InvalidArgumentException("Unsupported export format: {$format}");
        }

        return $path;
    }

    protected function resolveReport(string $type, array $filters): array
    {
        return match ($type) {
            'income' => $this->reportService->incomeReport($filters),
            'expense' => $this->reportService->expenseReport($filters),
            'payroll' => $this->reportService->payrollReport($filters),
            'budget' => $this->reportService->budgetReport($filters),
            'statements' => $this->reportService->financialStatements($filters),
            default => throw new InvalidArgumentException("Unknown report type: {$type}"),
        };
    }

    protected function rowsFromPayload(array $payload): array
    {
        $rows = [];

        foreach ($payload as $section => $value) {
            $rows[] = [
                'section' => $section,
                'payload' => $this->stringify($value),
            ];
        }

        return $rows;
    }

    protected function stringify(mixed $value): string
    {
        if (is_scalar($value) || $value === null) {
            return (string) $value;
        }

        return json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }
}
