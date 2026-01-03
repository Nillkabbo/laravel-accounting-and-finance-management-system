<?php

namespace App\Policies;

use App\Models\ExpenseApproval;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ExpenseApprovalPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasRole(['super-admin', 'admin', 'manager']);
    }

    public function submit(User $user): bool
    {
        return $user->hasRole(['super-admin', 'admin', 'manager']);
    }

    public function approve(User $user, ExpenseApproval $approval): bool
    {
        return $user->hasRole(['super-admin', 'admin', 'manager']);
    }

    public function reject(User $user, ExpenseApproval $approval): bool
    {
        return $this->approve($user, $approval);
    }
}
