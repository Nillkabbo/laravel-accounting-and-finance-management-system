<?php

namespace App\Observers;

use App\Models\Payroll;

class PayrollObserver
{
    use LogsChanges;

    public function updating(Payroll $payroll): void
    {
        $this->recordChanges($payroll);
    }
}
