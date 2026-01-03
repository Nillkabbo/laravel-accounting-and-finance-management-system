<?php

namespace App\Policies;

use App\Models\SalaryStructure;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class SalaryStructurePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasRole(['super-admin', 'admin', 'manager']);
    }

    public function view(User $user, SalaryStructure $structure): bool
    {
        return $this->viewAny($user) || $structure->employee->user_id === $user->id;
    }

    public function assign(User $user): bool
    {
        return $user->hasRole(['super-admin', 'admin']);
    }

    public function update(User $user, SalaryStructure $structure): bool
    {
        return $user->hasRole(['super-admin', 'admin']);
    }
}
