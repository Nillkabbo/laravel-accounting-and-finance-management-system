<?php

namespace App\Repositories;

use App\Models\JournalEntryItem;

class JournalEntryItemRepository extends BaseRepository
{
    public function __construct(JournalEntryItem $model)
    {
        parent::__construct($model);
    }
}
