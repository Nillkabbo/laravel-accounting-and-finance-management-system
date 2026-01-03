<?php

namespace App\Policies;

use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SystemSettingPolicy
{
    use HandlesAuthorization;
    use SettingPolicyTrait;

    public function viewAny(User $user): bool
    {
        return $this->allowed($user);
    }

    public function view(User $user, SystemSetting $setting): bool
    {
        return $this->allowed($user);
    }

    public function create(User $user): bool
    {
        return $this->allowed($user);
    }

    public function update(User $user, SystemSetting $setting): bool
    {
        return $this->allowed($user);
    }

    public function delete(User $user, SystemSetting $setting): bool
    {
        return $this->allowed($user);
    }
}
