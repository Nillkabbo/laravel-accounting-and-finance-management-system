<?php

namespace App\Http\Controllers\Api;

use function App\Helpers\logActivity;
use App\Http\Controllers\Api\ApiController;
use App\Models\Backup;
use App\Services\BackupService;
use Illuminate\Http\Request;

class BackupController extends ApiController
{
    public function __construct(private BackupService $service)
    {
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', Backup::class);

        $perPage = (int) $request->query('per_page', 15);

        return $this->successResponse($this->service->paginateBackups($perPage));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Backup::class);

        $type = $request->input('type') ?: Backup::TYPE_MANUAL;
        $backup = $this->service->createBackup($type);

        logActivity('backup.created', Backup::class, $backup->id, ['type' => $type]);

        return $this->createdResponse($backup);
    }
}
