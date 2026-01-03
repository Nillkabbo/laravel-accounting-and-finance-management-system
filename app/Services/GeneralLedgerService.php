<?php

namespace App\Services;

use App\Models\JournalEntry;
use App\Repositories\GeneralLedgerRepository;
use Illuminate\Support\Carbon;

class GeneralLedgerService extends BaseService
{
    public function __construct(GeneralLedgerRepository $repository)
    {
        parent::__construct($repository);
    }

    public function recordEntry(JournalEntry $entry): void
    {
        foreach ($entry->items as $item) {
            $previousBalance = $this->repository->query()
                ->where('chart_of_account_id', $item->chart_of_account_id)
                ->orderByDesc('id')
                ->value('balance') ?? '0';

            $debit = $this->normalizeAmount($item->debit);
            $credit = $this->normalizeAmount($item->credit);

            $balance = bcadd(
                $previousBalance,
                bcsub($debit, $credit, 2),
                2
            );

            $this->repository->create([
                'chart_of_account_id' => $item->chart_of_account_id,
                'date' => Carbon::parse($entry->date)->toDateString(),
                'debit' => $debit,
                'credit' => $credit,
                'balance' => $balance,
                'reference_type' => $entry::class,
                'reference_id' => $entry->id,
            ]);
        }
    }

    private function normalizeAmount(float $value): string
    {
        return bcadd((string) $value, '0', 2);
    }
}
