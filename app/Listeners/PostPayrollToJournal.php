<?php

namespace App\Listeners;

use App\Events\PayrollPaid;
use App\Services\JournalEntryService;

class PostPayrollToJournal
{
    public function __construct(private JournalEntryService $journalEntryService)
    {
    }

    public function handle(PayrollPaid $event): void
    {
        $this->journalEntryService->postPayroll($event->payroll, $event->initiatedBy);
    }
}
