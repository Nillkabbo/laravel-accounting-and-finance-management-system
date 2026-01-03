<?php

namespace App\Policies;

use App\Models\LoginHistory;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class LoginHistoryPolicy
{
    use HandlesAuthorization;
    use SettingPolicyTrait;

    public function viewAny(User $user): bool
    {
        return $this->allowed($user);
    }

    public function view(User $user, LoginHistory $history): bool
    {
        return $this->allowed($user);
    }
}
