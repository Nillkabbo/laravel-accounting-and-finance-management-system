<?php

namespace App\Listeners;

use App\Events\ExpenseCreated;
use App\Services\JournalEntryService;

class PostExpenseToJournal
{
    public function __construct(private JournalEntryService $journalEntryService)
    {
    }

    public function handle(ExpenseCreated $event): void
    {
        $this->journalEntryService->postExpense($event->expense);
    }
}
