<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogService
{
    public function __construct(private Request $request)
    {
    }

    public function log(string $action, ?string $modelType = null, ?int $modelId = null, array $meta = []): ActivityLog
    {
        return ActivityLog::create([
            'user_id' => $this->request->user()?->id,
            'action' => $action,
            'model_type' => $modelType,
            'model_id' => $modelId,
            'meta' => array_filter($meta),
            'ip_address' => $this->request->ip(),
            'user_agent' => $this->request->userAgent(),
        ]);
    }
}
