<?php

namespace App\Policies;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class PayrollPolicy
{
    use HandlesAuthorization;

    public function generate(User $user, Employee $employee): bool
    {
        return $user->hasRole(['super-admin', 'admin']);
    }

    public function viewAny(User $user): bool
    {
        return $user->hasRole(['super-admin', 'admin']);
    }

    public function view(User $user, Payroll $payroll): bool
    {
        return $user->hasRole(['super-admin', 'admin']) || $payroll->employee_id === $user->employee->id;
    }
}
