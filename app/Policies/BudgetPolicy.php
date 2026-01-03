<?php

namespace App\Policies;

use App\Models\Budget;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BudgetPolicy
{
    use HandlesAuthorization;

    private const AUDIT_ROLES = ['super-admin', 'admin', 'accountant'];

    public function viewAny(User $user): bool
    {
        return $user->hasRole(self::AUDIT_ROLES);
    }

    public function view(User $user, Budget $budget): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(self::AUDIT_ROLES);
    }

    public function update(User $user, Budget $budget): bool
    {
        return $user->hasRole(self::AUDIT_ROLES);
    }

    public function delete(User $user, Budget $budget): bool
    {
        return $user->hasRole(['super-admin', 'admin']);
    }
}
