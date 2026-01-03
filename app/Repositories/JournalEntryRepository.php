<?php

namespace App\Repositories;

use App\Models\JournalEntry;

class JournalEntryRepository extends BaseRepository
{
    public function __construct(JournalEntry $model)
    {
        parent::__construct($model);
    }
}
