<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\ApiController;
use App\Jobs\GenerateExportJob;
use App\Models\Income;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use function App\Helpers\logActivity;

class ExportController extends ApiController
{
    public function export(Request $request)
    {
        $this->authorize('viewAny', Income::class);

        $payload = $request->validate([
            'type' => ['required', 'string', 'in:income,expense,payroll,budget,statements'],
            'format' => ['required', 'string', 'in:excel,pdf'],
            'from' => ['sometimes', 'date'],
            'to' => ['sometimes', 'date', 'after_or_equal:from'],
            'category_id' => ['sometimes', 'integer'],
            'department_id' => ['sometimes', 'integer'],
            'status' => ['sometimes', 'string'],
            'period_month' => ['sometimes', 'integer', 'between:1,12'],
            'period_year' => ['sometimes', 'integer'],
            'employee_id' => ['sometimes', 'integer'],
        ]);

        $filters = collect($payload)
            ->only(['from', 'to', 'category_id', 'department_id', 'status', 'period_month', 'period_year', 'employee_id'])
            ->filter()
            ->toArray();

        $file = GenerateExportJob::dispatchSync(
            $payload['type'],
            $filters,
            $payload['format'],
            $request->user()?->id
        );

        logActivity('export.generated', Income::class, null, [
            'type' => $payload['type'],
            'format' => $payload['format'],
        ]);

        return $this->successResponse(['path' => Storage::url($file)]);
    }
}
