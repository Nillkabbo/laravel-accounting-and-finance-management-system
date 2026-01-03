<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreSystemSettingRequest;
use App\Http\Requests\UpdateSystemSettingRequest;
use App\Models\SystemSetting;
use App\Repositories\SystemSettingRepository;
use App\Services\SystemSettingService;
use function App\Helpers\logActivity;

class SystemSettingController extends ApiController
{
    public function __construct(
        private SystemSettingService $service,
        private SystemSettingRepository $repository
    ) {
        $this->authorizeResource(SystemSetting::class, 'system_setting');
    }

    public function index()
    {
        $this->authorize('viewAny', SystemSetting::class);

        return $this->successResponse($this->repository->all());
    }

    public function store(StoreSystemSettingRequest $request)
    {
        $setting = $this->service->create($request->validated());
        logActivity('system_setting.created', SystemSetting::class, $setting->id);

        return $this->createdResponse($setting);
    }

    public function show(SystemSetting $system_setting)
    {
        return $this->successResponse($system_setting);
    }

    public function update(UpdateSystemSettingRequest $request, SystemSetting $system_setting)
    {
        $updated = $this->service->update($system_setting, $request->validated());
        logActivity('system_setting.updated', SystemSetting::class, $updated->id);

        return $this->successResponse($updated);
    }

    public function destroy(SystemSetting $system_setting)
    {
        logActivity('system_setting.deleted', SystemSetting::class, $system_setting->id);
        $system_setting->delete();

        return $this->successResponse([], 'System setting deleted.');
    }
}
