<?php

namespace App\Http\Livewire\Accounting;

use App\Models\ChartOfAccount;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
use App\Services\JournalEntryService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class JournalEntries extends Component
{
    public string $description = '';
    public array $items = [];
    public ?int $accountId = null;

    public function mount()
    {
        $this->items = [
            ['account_id' => null, 'debit' => 0, 'credit' => 0],
            ['account_id' => null, 'debit' => 0, 'credit' => 0],
        ];
    }

    public function addRow(): void
    {
        $this->items[] = ['account_id' => null, 'debit' => 0, 'credit' => 0];
    }

    public function removeRow(int $index): void
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }

    public function submit(JournalEntryService $service)
    {
        $this->validate([
            'description' => ['required', 'string'],
            'items.*.account_id' => ['required', 'exists:chart_of_accounts,id'],
            'items.*.debit' => ['nullable', 'numeric', 'min:0'],
            'items.*.credit' => ['nullable', 'numeric', 'min:0'],
        ]);

        $debTotal = collect($this->items)->sum('debit');
        $credTotal = collect($this->items)->sum('credit');

        if (abs($debTotal - $credTotal) > 0.01) {
            $this->addError('items', 'Debits and credits must balance.');
            return;
        }

        $service->create([
            'description' => $this->description,
            'items' => $this->items,
        ]);

        $this->description = '';
        $this->items = [
            ['account_id' => null, 'debit' => 0, 'credit' => 0],
            ['account_id' => null, 'debit' => 0, 'credit' => 0],
        ];
        $this->dispatchBrowserEvent('journal-saved');
    }

    public function render()
    {
        $ledger = Schema::hasTable((new JournalEntry)->getTable())
            ? JournalEntry::withCount('items')
                ->orderByDesc('created_at')
                ->limit(8)
                ->get()
            : collect();

        return view('livewire.accounting.journal-entries', [
            'accounts' => Schema::hasTable((new ChartOfAccount)->getTable())
                ? ChartOfAccount::orderBy('code')->get()
                : collect(),
            'ledger' => $ledger,
        ]);
    }
}
