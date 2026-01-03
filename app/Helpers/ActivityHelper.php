<?php

namespace App\Helpers;

use App\Services\ActivityLogService;

function logActivity(string $action, ?string $modelType = null, ?int $modelId = null, array $meta = []): void
{
    app(ActivityLogService::class)->log($action, $modelType, $modelId, $meta);
}
