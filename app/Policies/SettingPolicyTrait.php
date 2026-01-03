<?php

namespace App\Policies;

use App\Models\User;

trait SettingPolicyTrait
{
    protected function managementRoles(array $roles = ['super-admin', 'admin']): array
    {
        return $roles;
    }

    protected function allowed(User $user, array $roles = null): bool
    {
        return $user->hasRole($roles ?? $this->managementRoles());
    }
}
