<?php

namespace App\Events;

use App\Models\Payroll;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PayrollPaid
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(public Payroll $payroll, public ?int $initiatedBy = null)
    {
    }
}
