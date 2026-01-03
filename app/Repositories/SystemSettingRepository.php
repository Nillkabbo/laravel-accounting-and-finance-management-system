<?php

namespace App\Repositories;

use App\Models\SystemSetting;

class SystemSettingRepository extends BaseRepository
{
    public function __construct(SystemSetting $model)
    {
        parent::__construct($model);
    }
}
