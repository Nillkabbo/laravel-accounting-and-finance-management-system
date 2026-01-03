<?php

namespace App\Repositories;

use App\Models\ExpenseAttachment;

class ExpenseAttachmentRepository extends BaseRepository
{
    public function __construct(ExpenseAttachment $model)
    {
        parent::__construct($model);
    }
}
