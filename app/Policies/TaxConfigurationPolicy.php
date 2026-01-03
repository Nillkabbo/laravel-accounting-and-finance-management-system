<?php

namespace App\Policies;

use App\Models\TaxConfiguration;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TaxConfigurationPolicy
{
    use HandlesAuthorization;
    use SettingPolicyTrait;

    public function viewAny(User $user): bool
    {
        return $this->allowed($user);
    }

    public function view(User $user, TaxConfiguration $config): bool
    {
        return $this->allowed($user);
    }

    public function create(User $user): bool
    {
        return $this->allowed($user);
    }

    public function update(User $user, TaxConfiguration $config): bool
    {
        return $this->allowed($user);
    }

    public function delete(User $user, TaxConfiguration $config): bool
    {
        return $this->allowed($user);
    }
}
