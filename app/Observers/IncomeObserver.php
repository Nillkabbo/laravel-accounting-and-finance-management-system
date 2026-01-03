<?php

namespace App\Observers;

use App\Models\Income;

class IncomeObserver
{
    use LogsChanges;

    public function updating(Income $income): void
    {
        $this->recordChanges($income);
    }
}
