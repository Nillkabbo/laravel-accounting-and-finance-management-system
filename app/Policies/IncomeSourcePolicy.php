<?php

namespace App\Policies;

use App\Models\IncomeSource;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class IncomeSourcePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasRole(['super-admin', 'admin', 'accountant']);
    }

    public function view(User $user, IncomeSource $source): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['super-admin', 'admin']);
    }

    public function update(User $user, IncomeSource $source): bool
    {
        return $this->create($user);
    }

    public function delete(User $user, IncomeSource $source): bool
    {
        return $this->create($user);
    }
}
