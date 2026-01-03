<?php

namespace App\Observers;

use App\Models\Expense;

class ExpenseObserver
{
    use LogsChanges;

    public function updating(Expense $expense): void
    {
        $this->recordChanges($expense);
    }
}
