<?php

namespace App\Policies;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ExpensePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasRole(['super-admin', 'admin', 'accountant', 'manager']);
    }

    public function view(User $user, Expense $expense): bool
    {
        return $this->viewAny($user) || $expense->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['super-admin', 'admin', 'accountant']);
    }

    public function update(User $user, Expense $expense): bool
    {
        return $user->hasRole(['super-admin', 'admin']) || $expense->user_id === $user->id;
    }

    public function delete(User $user, Expense $expense): bool
    {
        return $user->hasRole(['super-admin', 'admin']);
    }

    public function attach(User $user): bool
    {
        return $this->create($user);
    }
}
