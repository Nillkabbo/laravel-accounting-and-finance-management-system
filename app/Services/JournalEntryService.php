<?php

namespace App\Services;

use App\Models\ChartOfAccount;
use App\Models\Expense;
use App\Models\Income;
use App\Models\JournalEntry;
use App\Models\Payroll;
use App\Models\User;
use Database\Seeders\ChartOfAccountSeeder;
use App\Repositories\JournalEntryItemRepository;
use App\Repositories\JournalEntryRepository;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class JournalEntryService extends BaseService
{
    public function __construct(
        JournalEntryRepository $repository,
        private JournalEntryItemRepository $itemRepository,
        private GeneralLedgerService $generalLedgerService
    ) {
        parent::__construct($repository);
    }

    private array $accountCache = [];
    private bool $chartAccountsSeeded = false;

    public function postIncome(Income $income): JournalEntry
    {
        $cashAccount = $this->accountByCode('1010');
        $revenueAccount = $this->accountByCode('4010');

        $description = "Income #{$income->id}";

        if ($existing = $this->findExistingEntry($description)) {
            return $existing;
        }

        return $this->createEntry([
            'date' => $income->date,
            'description' => $description,
            'user_id' => $income->user_id,
        ], [
            [
                'chart_of_account_id' => $cashAccount->id,
                'debit' => (float) $income->amount,
            ],
            [
                'chart_of_account_id' => $revenueAccount->id,
                'credit' => (float) $income->amount,
            ],
        ]);
    }

    public function postExpense(Expense $expense): JournalEntry
    {
        $expenseAccount = $this->accountByCode('5010');
        $cashAccount = $this->accountByCode('1010');

        $description = $expense->description ?? "Expense #{$expense->id}";

        if ($existing = $this->findExistingEntry($description)) {
            return $existing;
        }

        return $this->createEntry([
            'date' => $expense->date,
            'description' => $description,
            'user_id' => $expense->user_id,
        ], [
            [
                'chart_of_account_id' => $expenseAccount->id,
                'debit' => (float) $expense->amount,
            ],
            [
                'chart_of_account_id' => $cashAccount->id,
                'credit' => (float) $expense->amount,
            ],
        ]);
    }

    public function postPayroll(Payroll $payroll, ?int $initiatedBy = null): JournalEntry
    {
        $expenseAccount = $this->accountByCode('5010');
        $cashAccount = $this->accountByCode('1010');

        $userId = $initiatedBy ?? $payroll->employee?->user_id ?? User::query()->value('id') ?? 1;
        $description = "Payroll #{$payroll->id}";

        if ($existing = $this->findExistingEntry($description)) {
            return $existing;
        }

        return $this->createEntry([
            'date' => now()->toDateString(),
            'description' => $description,
            'user_id' => $userId,
        ], [
            [
                'chart_of_account_id' => $expenseAccount->id,
                'debit' => (float) $payroll->net_salary,
            ],
            [
                'chart_of_account_id' => $cashAccount->id,
                'credit' => (float) $payroll->net_salary,
            ],
        ]);
    }

    private function accountByCode(string $code): ChartOfAccount
    {
        if (! isset($this->accountCache[$code])) {
            $account = ChartOfAccount::where('code', $code)->first();

            if (! $account) {
                $this->seedChartAccounts();
                $account = ChartOfAccount::where('code', $code)->firstOrFail();
            }

            $this->accountCache[$code] = $account;
        }

        return $this->accountCache[$code];
    }

    private function seedChartAccounts(): void
    {
        if ($this->chartAccountsSeeded) {
            return;
        }

        (new ChartOfAccountSeeder())->run();
        $this->chartAccountsSeeded = true;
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

            $this->generalLedgerService->recordEntry($entry);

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

    private function findExistingEntry(string $description): ?JournalEntry
    {
        return $this->repository->query()
            ->where('description', $description)
            ->orderByDesc('id')
            ->first();
    }
}
