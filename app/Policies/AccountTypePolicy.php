<?php

namespace App\Policies;

use App\Models\AccountType;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AccountTypePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasRole(['super-admin', 'admin', 'accountant', 'manager']);
    }

    public function view(User $user, AccountType $accountType): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['super-admin', 'admin', 'accountant']);
    }

    public function update(User $user, AccountType $accountType): bool
    {
        return $this->create($user);
    }

    public function delete(User $user, AccountType $accountType): bool
    {
        return $user->hasRole(['super-admin', 'admin']);
    }
}
