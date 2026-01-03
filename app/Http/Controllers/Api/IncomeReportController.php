<?php

namespace App\Http\Controllers\Api;

use App\Models\Income;
use App\Services\IncomeReportService;
use function App\Helpers\logActivity;

class IncomeReportController extends ApiController
{
    public function __construct(private IncomeReportService $service)
    {
    }

    public function index()
    {
        $this->authorize('viewAny', Income::class);

        $filters = array_filter(request()->only([
            'from',
            'to',
            'category_id',
            'source_id',
        ]));

        $reports = $this->service->report($filters);
        logActivity('income.report.viewed', Income::class, null, ['filters' => $filters]);

        return $this->successResponse($reports);
    }
}
