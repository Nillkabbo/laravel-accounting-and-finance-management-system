<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BackupPolicy
{
    use HandlesAuthorization;

    private const MANAGERS = ['super-admin', 'admin'];

    public function viewAny(User $user): bool
    {
        return $user->hasRole(self::MANAGERS);
    }

    public function view(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(self::MANAGERS);
    }

    public function restore(User $user): bool
    {
        return $user->hasRole('super-admin');
    }
}
