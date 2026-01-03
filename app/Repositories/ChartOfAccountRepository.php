<?php

namespace App\Repositories;

use App\Models\ChartOfAccount;
use Illuminate\Support\Collection;

class ChartOfAccountRepository extends BaseRepository
{
    public function __construct(ChartOfAccount $model)
    {
        parent::__construct($model);
    }

    public function allWithRelations(): Collection
    {
        return $this->model->with(['accountType', 'parent'])->get();
    }
}
