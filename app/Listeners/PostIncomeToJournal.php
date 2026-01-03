<?php

namespace App\Listeners;

use App\Events\IncomeCreated;
use App\Services\JournalEntryService;

class PostIncomeToJournal
{
    public function __construct(private JournalEntryService $journalEntryService)
    {
    }

    public function handle(IncomeCreated $event): void
    {
        $this->journalEntryService->postIncome($event->income);
    }
}
