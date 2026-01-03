<?php

namespace App\Policies;

use App\Models\DataChangeLog;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class DataChangeLogPolicy
{
    use HandlesAuthorization;
    use SettingPolicyTrait;

    public function viewAny(User $user): bool
    {
        return $this->allowed($user);
    }

    public function view(User $user, DataChangeLog $log): bool
    {
        return $this->allowed($user);
    }
}
