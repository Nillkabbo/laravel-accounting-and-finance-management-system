<?php

namespace App\Jobs;

use App\Services\ExportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateExportJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        private string $type,
        private array $filters,
        private string $format,
        private ?int $requestedBy = null
    ) {
    }

    public function handle(ExportService $exportService): string
    {
        return $exportService->generateExport($this->type, $this->filters, $this->format, $this->requestedBy);
    }
}
