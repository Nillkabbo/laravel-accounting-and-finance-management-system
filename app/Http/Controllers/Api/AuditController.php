<?php

namespace App\Http\Controllers\Api;

use App\Services\AuditService;
use Illuminate\Http\Request;
use function App\Helpers\logActivity;

class AuditController extends ApiController
{
    public function __construct(private AuditService $service)
    {
    }

    public function logs(Request $request)
    {
        $this->authorize('viewAny', \App\Models\AuditLog::class);
        $filters = $request->only(['user_id', 'action']);

        logActivity('audit.logs.viewed', \App\Models\AuditLog::class, null, ['filters' => $filters]);

        return $this->successResponse($this->service->logs($filters));
    }

    public function loginHistory(Request $request)
    {
        $this->authorize('viewAny', \App\Models\LoginHistory::class);
        $filters = $request->only(['user_id', 'login_from', 'login_to']);

        logActivity('audit.logins.viewed', \App\Models\LoginHistory::class, null, ['filters' => $filters]);

        return $this->successResponse($this->service->loginHistory($filters));
    }

    public function dataChanges(Request $request)
    {
        $this->authorize('viewAny', \App\Models\DataChangeLog::class);
        $filters = $request->only(['model_type', 'field_name']);

        logActivity('audit.data_changes.viewed', \App\Models\DataChangeLog::class, null, ['filters' => $filters]);

        return $this->successResponse($this->service->dataChanges($filters));
    }
}
