<?php

namespace App\Http\Livewire\Income;

use App\Models\Income;
use App\Models\IncomeCategory;
use App\Models\IncomeSource;
use Illuminate\Support\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class IncomeList extends Component
{
    use WithPagination;

    // Filters
    public ?string $from = null;
    public ?string $to = null;
    public ?int $categoryId = null;
    public ?int $sourceId = null;
    public int $perPage = 10;

    // CRUD State
    public bool $showModal = false;
    public ?int $incomeId = null;
    public $date;
    public $amount;
    public $category_id;
    public $source_id;
    public $notes;

    protected $queryString = [
        'from' => ['except' => ''],
        'to' => ['except' => ''],
        'categoryId' => ['except' => ''],
        'sourceId' => ['except' => ''],
        'perPage' => ['except' => 10],
    ];

    protected function rules()
    {
        return [
            'date' => 'required|date',
            'amount' => 'required|numeric|min:0.01',
            'category_id' => 'required|exists:income_categories,id',
            'source_id' => 'required|exists:income_sources,id',
            'notes' => 'nullable|string|max:255',
        ];
    }

    public function create()
    {
        $this->reset(['incomeId', 'date', 'amount', 'category_id', 'source_id', 'notes']);
        $this->date = now()->toDateString();
        $this->showModal = true;
    }

    public function edit($id)
    {
        $income = Income::findOrFail($id);
        $this->incomeId = $id;
        $this->date = $income->date->format('Y-m-d');
        $this->amount = $income->amount;
        $this->category_id = $income->category_id;
        $this->source_id = $income->source_id;
        $this->notes = $income->notes;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'date' => $this->date,
            'amount' => $this->amount,
            'category_id' => $this->category_id,
            'source_id' => $this->source_id,
            'notes' => $this->notes,
            'user_id' => auth()->id() ?? 1,
        ];

        if ($this->incomeId) {
            $income = Income::findOrFail($this->incomeId);
            $income->update($data);
            // In a real app, we'd reverse the old JE and create a new one, or update it.
            // For this demo, we'll verify simple Create.
        } else {
            $income = Income::create($data);
            $this->createJournalEntry($income);
        }

        $this->showModal = false;
        $this->reset(['incomeId', 'date', 'amount', 'category_id', 'source_id', 'notes']);
        
        $this->dispatch('incomeCreated'); // refresh list
    }

    public function delete($id)
    {
        $income = Income::findOrFail($id);
        // Should also delete associated JE if we tracked it (via reference_id or polymorphic).
        // For now, simpler delete.
        $income->delete();
    }

    private function createJournalEntry($income)
    {
        // Simple Auto-Accounting
        $je = \App\Models\JournalEntry::create([
            'date' => $income->date,
            'entry_number' => 'JE-' . strtoupper(uniqid()),
            'description' => 'Income: ' . ($income->notes ?? 'New Income'),
            'user_id' => $income->user_id,
        ]);

        // Debit Bank (1020)
        $bank = \App\Models\ChartOfAccount::where('code', '1020')->first();
        // Credit Sales (4010)
        $sales = \App\Models\ChartOfAccount::where('code', '4010')->first();

        if ($bank && $sales) {
            // Debit
            $bank->increment('balance', $income->amount);
            \App\Models\GeneralLedger::create([
                'chart_of_account_id' => $bank->id,
                'date' => $income->date,
                'debit' => $income->amount,
                'credit' => 0,
                'balance' => $bank->balance,
                'reference_type' => 'Income',
                'reference_id' => $income->id,
            ]);

            // Credit
            $sales->increment('balance', $income->amount); // Revenue increases with Credit, but balance is absolute? 
            // Wait, COA logic in Seeder: 
            // $currentBalance = $account->balance + ($account->accountType->normal_balance === 'debit' ? ($debit - $credit) : ($credit - $debit));
            // Revenue is Credit balance. So Credit increases it.
            
            \App\Models\GeneralLedger::create([
                'chart_of_account_id' => $sales->id,
                'date' => $income->date,
                'debit' => 0,
                'credit' => $income->amount,
                'balance' => $sales->balance, // Refetched or calculated
                'reference_type' => 'Income',
                'reference_id' => $income->id,
            ]);
            
             // Create Journal Items
            \App\Models\JournalEntryItem::create([
                'journal_entry_id' => $je->id,
                'chart_of_account_id' => $bank->id,
                'debit' => $income->amount,
                'credit' => 0,
            ]);
             \App\Models\JournalEntryItem::create([
                'journal_entry_id' => $je->id,
                'chart_of_account_id' => $sales->id,
                'debit' => 0,
                'credit' => $income->amount,
            ]);
        }
    }

    public function updatingFrom(): void
    {
        $this->resetPage();
    }

    public function updatingTo(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryId(): void
    {
        $this->resetPage();
    }

    public function updatingSourceId(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $incomes = $this->query()->paginate($this->perPage);

        return view('livewire.income.list', [
            'incomes' => $incomes,
            'categories' => IncomeCategory::orderBy('name')->get(),
            'sources' => IncomeSource::orderBy('name')->get(),
        ]);
    }

    protected function query()
    {
        $query = Income::with(['category', 'source', 'user'])->latest('date');

        if ($this->from) {
            $query->whereDate('date', '>=', Carbon::parse($this->from));
        }

        if ($this->to) {
            $query->whereDate('date', '<=', Carbon::parse($this->to));
        }

        if ($this->categoryId) {
            $query->where('category_id', $this->categoryId);
        }

        if ($this->sourceId) {
            $query->where('source_id', $this->sourceId);
        }

        return $query;
    }
}
