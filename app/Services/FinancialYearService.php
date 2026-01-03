<?php

namespace App\Services;

use App\Models\FinancialYear;
use App\Repositories\FinancialYearRepository;
use Illuminate\Support\Facades\DB;

class FinancialYearService extends BaseService
{
    public function __construct(FinancialYearRepository $repository)
    {
        parent::__construct($repository);
    }

    public function activate(FinancialYear $year): FinancialYear
    {
        return DB::transaction(function () use ($year) {
            $this->repository->query()->update(['is_active' => false]);
            return $this->repository->update($year, ['is_active' => true]);
        });
    }
}
