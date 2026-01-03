<?php

namespace App\Policies;

use App\Models\IncomeCategory;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class IncomeCategoryPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasRole(['super-admin', 'admin', 'accountant', 'manager']);
    }

    public function view(User $user, IncomeCategory $category): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['super-admin', 'admin', 'accountant']);
    }

    public function update(User $user, IncomeCategory $category): bool
    {
        return $this->create($user);
    }

    public function delete(User $user, IncomeCategory $category): bool
    {
        return $user->hasRole(['super-admin', 'admin']);
    }
}
