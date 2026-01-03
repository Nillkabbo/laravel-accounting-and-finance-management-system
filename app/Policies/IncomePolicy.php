<?php

namespace App\Policies;

use App\Models\Income;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class IncomePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasRole(['super-admin', 'admin', 'accountant']);
    }

    public function view(User $user, Income $income): bool
    {
        return $this->viewAny($user) || $income->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['super-admin', 'admin', 'accountant']);
    }

    public function update(User $user, Income $income): bool
    {
        return $user->hasRole(['super-admin', 'admin']) || $income->user_id === $user->id;
    }

    public function delete(User $user, Income $income): bool
    {
        return $user->hasRole(['super-admin', 'admin']);
    }
}
