<?php

namespace App\Repositories;

use App\Models\Backup;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class BackupRepository extends BaseRepository
{
    public function __construct(Backup $model)
    {
        parent::__construct($model);
    }

    public function latest(): Builder
    {
        return $this->query()->orderBy('created_at', 'desc');
    }

    public function latestPaginated(int $perPage = 15): LengthAwarePaginator
    {
        return $this->latest()->paginate($perPage);
    }
}
