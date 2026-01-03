<?php

namespace App\Policies;

use App\Models\ChartOfAccount;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ChartOfAccountPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasRole(['super-admin', 'admin', 'accountant', 'manager']);
    }

    public function view(User $user, ChartOfAccount $account): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['super-admin', 'admin', 'accountant']);
    }

    public function update(User $user, ChartOfAccount $account): bool
    {
        return $this->create($user);
    }

    public function delete(User $user, ChartOfAccount $account): bool
    {
        return $user->hasRole(['super-admin', 'admin']);
    }
}
