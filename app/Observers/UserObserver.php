<?php

namespace App\Observers;

use App\Models\User;

class UserObserver
{
    use LogsChanges;

    public function updating(User $user): void
    {
        $this->recordChanges($user);
    }
}
