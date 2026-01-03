<?php

namespace App\Http\Livewire\Reports\Concerns;

use App\Jobs\GenerateExportJob;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Throwable;
use function App\Helpers\logActivity;

trait ExportableReport
{
    public bool $exporting = false;
    public ?string $exportLink = null;
    public ?string $exportMessage = null;

    abstract protected function reportType(): string;

    abstract protected function cleanFilters(): array;

    public function exportReport(string $format): void
    {
        $this->resetExportState();

        try {
            $this->exporting = true;

            $path = GenerateExportJob::dispatchSync(
                $this->reportType(),
                $this->cleanFilters(),
                $format,
                Auth::id()
            );

            $this->exportLink = Storage::url($path);
            logActivity('export.generated', null, null, [
                'type' => $this->reportType(),
                'format' => $format,
            ]);
        } catch (Throwable $exception) {
            $this->exportMessage = 'Export failed: '.$exception->getMessage();
        } finally {
            $this->exporting = false;
        }
    }

    protected function resetExportState(): void
    {
        $this->exportLink = null;
        $this->exportMessage = null;
    }
}
