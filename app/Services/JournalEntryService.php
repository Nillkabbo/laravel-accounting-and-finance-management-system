<?php

namespace App\Services;

use App\Models\JournalEntry;
use App\Repositories\JournalEntryItemRepository;
use App\Repositories\JournalEntryRepository;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class JournalEntryService extends BaseService
{
    public function __construct(
        JournalEntryRepository $repository,
        private JournalEntryItemRepository $itemRepository
    ) {
        parent::__construct($repository);
    }

    public function createEntry(array $attributes, array $items): JournalEntry
    {
        $normalizedItems = $this->normalizeItems($items);
        $this->ensureBalanced($normalizedItems);

        $attributes['entry_number'] = $attributes['entry_number'] ?? $this->nextEntryNumber();

        return DB::transaction(function () use ($attributes, $normalizedItems) {
            $entry = $this->repository->create($attributes);

            foreach ($normalizedItems as $item) {
                $item['journal_entry_id'] = $entry->id;
                $this->itemRepository->create($item);
            }

            return $entry->load(['items.chartOfAccount']);
        });
    }

    private function normalizeItems(array $items): array
    {
        return array_map(function (array $item) {
            return [
                'chart_of_account_id' => $item['chart_of_account_id'],
                'debit' => (float) $this->normalizeAmount($item['debit'] ?? 0),
                'credit' => (float) $this->normalizeAmount($item['credit'] ?? 0),
                'description' => $item['description'] ?? null,
            ];
        }, $items);
    }

    private function ensureBalanced(array $items): void
    {
        $totalDebit = '0';
        $totalCredit = '0';

        foreach ($items as $item) {
            $debit = $this->normalizeAmount($item['debit']);
            $credit = $this->normalizeAmount($item['credit']);

            if (bccomp($debit, '0', 2) <= 0 && bccomp($credit, '0', 2) <= 0) {
                throw new InvalidArgumentException('Each journal item must have a debit or credit amount.');
            }

            $totalDebit = bcadd($totalDebit, $debit, 2);
            $totalCredit = bcadd($totalCredit, $credit, 2);
        }

        if (bccomp($totalDebit, $totalCredit, 2) !== 0) {
            throw new InvalidArgumentException('Debits and credits must be balanced.');
        }
    }

    private function nextEntryNumber(): string
    {
        $maxId = $this->repository->query()->max('id') ?? 0;

        return sprintf('JE-%06d', $maxId + 1);
    }

    private function normalizeAmount(float|int|string $value): string
    {
        return bcadd((string) $value, '0', 2);
    }
}
