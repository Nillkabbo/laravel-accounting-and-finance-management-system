<?php

namespace App\Policies;

use App\Models\FinancialYear;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class FinancialYearPolicy
{
    use HandlesAuthorization;
    use SettingPolicyTrait;

    public function viewAny(User $user): bool
    {
        return $this->allowed($user);
    }

    public function view(User $user, FinancialYear $year): bool
    {
        return $this->allowed($user);
    }

    public function create(User $user): bool
    {
        return $this->allowed($user);
    }

    public function update(User $user, FinancialYear $year): bool
    {
        return $this->allowed($user);
    }

    public function delete(User $user, FinancialYear $year): bool
    {
        return $this->allowed($user);
    }
}
