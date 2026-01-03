<?php

namespace App\Policies;

use App\Models\ExpenseAttachment;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ExpenseAttachmentPolicy
{
    use HandlesAuthorization;

    public function view(User $user, ExpenseAttachment $attachment): bool
    {
        return $user->hasRole(['super-admin', 'admin', 'accountant']);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(['super-admin', 'admin', 'accountant']);
    }

    public function delete(User $user, ExpenseAttachment $attachment): bool
    {
        return $user->hasRole(['super-admin', 'admin']);
    }
}
