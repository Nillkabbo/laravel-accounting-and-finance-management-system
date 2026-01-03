<?php

namespace App\Http\Controllers\Api;

use function App\Helpers\logActivity;
use App\Http\Controllers\Api\ApiController;
use App\Models\Backup;
use App\Services\RestoreService;
use Illuminate\Http\Request;

class RestoreController extends ApiController
{
    public function __construct(private RestoreService $service)
    {
    }

    public function restore(Request $request)
    {
        $attributes = $request->validate([
            'backup_id' => ['required', 'exists:backups,id'],
        ]);

        $backup = Backup::findOrFail($attributes['backup_id']);

        $this->authorize('restore', $backup);

        $this->service->restore($backup);

        logActivity('backup.restored', Backup::class, $backup->id);

        return $this->successResponse([], 'Restore completed');
    }
}
