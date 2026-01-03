<?php

namespace App\Services;

use App\Repositories\SystemSettingRepository;

class SystemSettingService extends BaseService
{
    public function __construct(SystemSettingRepository $repository)
    {
        parent::__construct($repository);
    }
}
