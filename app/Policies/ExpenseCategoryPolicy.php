<?php

namespace App\Policies;

use App\Models\ExpenseCategory;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ExpenseCategoryPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasRole(['super-admin', 'admin', 'accountant']);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['super-admin', 'admin']);
    }

    public function update(User $user, ExpenseCategory $category): bool
    {
        return $this->create($user);
    }

    public function delete(User $user, ExpenseCategory $category): bool
    {
        return $this->create($user);
    }
}
