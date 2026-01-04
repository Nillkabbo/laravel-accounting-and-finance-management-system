<?php

namespace App\Http\Livewire\Expense;

use App\Models\Department;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Support\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class ExpenseList extends Component
{
    use WithPagination;

    public ?string $from = null;
    public ?string $to = null;
    public ?int $categoryId = null;
    public ?int $departmentId = null;
    public ?string $status = null;
    public int $perPage = 12;

    protected $queryString = [
        'from' => ['except' => ''],
        'to' => ['except' => ''],
        'categoryId' => ['except' => ''],
        'departmentId' => ['except' => ''],
        'status' => ['except' => ''],
        'perPage' => ['except' => 12],
    ];

    // CRUD State
    public bool $showModal = false;
    public ?int $expenseId = null;
    public $date;
    public $amount;
    public $category_id;
    public $department_id;
    public $description;
    public $statusInput = 'pending'; // Renamed to avoid overlap with filter status

    protected function rules()
    {
        return [
            'date' => 'required|date',
            'amount' => 'required|numeric|min:0.01',
            'category_id' => 'required|exists:expense_categories,id',
            'department_id' => 'required|exists:departments,id',
            'description' => 'required|string|max:255',
            'statusInput' => 'required|in:pending,approved,rejected',
        ];
    }
    
    public function create()
    {
        $this->reset(['expenseId', 'date', 'amount', 'category_id', 'department_id', 'description', 'statusInput']);
        $this->date = now()->toDateString();
        $this->statusInput = 'pending';
        $this->showModal = true;
    }

    public function edit($id)
    {
        $expense = Expense::findOrFail($id);
        $this->expenseId = $id;
        $this->date = $expense->date->format('Y-m-d');
        $this->amount = $expense->amount;
        $this->category_id = $expense->category_id;
        $this->department_id = $expense->department_id;
        $this->description = $expense->description;
        $this->statusInput = $expense->status;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'date' => $this->date,
            'amount' => $this->amount,
            'category_id' => $this->category_id,
            'department_id' => $this->department_id,
            'description' => $this->description,
            'status' => $this->statusInput,
            'user_id' => auth()->id() ?? 1,
        ];

        if ($this->expenseId) {
            $expense = Expense::findOrFail($this->expenseId);
            $expense->update($data);
        } else {
            $expense = Expense::create($data);
            $this->createAccountingEntry($expense);
        }

        $this->showModal = false;
        $this->reset(['expenseId', 'date', 'amount', 'category_id', 'department_id', 'description', 'statusInput']);
        
        $this->dispatch('expenseCreated'); // refresh list
    }

    public function delete($id)
    {
        $expense = Expense::findOrFail($id);
        $expense->delete();
    } 

    private function createAccountingEntry($expense)
    {
        // Only entries for Payables (Approved)
        if ($expense->status !== 'approved') return;

        // Debit: Expense (Hardcode 5020 Rent for now, or similar)
        // Ideally map category -> COA.
        $debitCode = '5020'; 
        
        // Credit: Accounts Payable (2010)
        $creditCode = '2010';

        $drAccount = \App\Models\ChartOfAccount::where('code', $debitCode)->first();
        $crAccount = \App\Models\ChartOfAccount::where('code', $creditCode)->first();

        if ($drAccount && $crAccount) {
            $je = \App\Models\JournalEntry::create([
                'date' => $expense->date,
                'entry_number' => 'JE-' . strtoupper(uniqid()),
                'description' => 'Expense: ' . $expense->description,
                'user_id' => $expense->user_id,
            ]);

            // Dr Expense
            $drAccount->increment('balance', $expense->amount);
             \App\Models\GeneralLedger::create([
                'chart_of_account_id' => $drAccount->id,
                'date' => $expense->date,
                'debit' => $expense->amount,
                'credit' => 0,
                'balance' => $drAccount->balance,
                'reference_type' => 'Expense',
                'reference_id' => $expense->id,
            ]);

            // Cr Payable
             $crAccount->increment('balance', $expense->amount); 

             \App\Models\GeneralLedger::create([
                'chart_of_account_id' => $crAccount->id,
                'date' => $expense->date,
                'debit' => 0,
                'credit' => $expense->amount,
                'balance' => $crAccount->balance,
                'reference_type' => 'Expense',
                'reference_id' => $expense->id,
            ]);

             // Items
             \App\Models\JournalEntryItem::create([
                'journal_entry_id' => $je->id,
                'chart_of_account_id' => $drAccount->id,
                'debit' => $expense->amount,
                'credit' => 0,
            ]);
             \App\Models\JournalEntryItem::create([
                'journal_entry_id' => $je->id,
                'chart_of_account_id' => $crAccount->id,
                'debit' => 0,
                'credit' => $expense->amount,
            ]);
        }
    }

    public function updating($name, $value): void
    {
        if (in_array($name, ['from', 'to', 'categoryId', 'departmentId', 'status'], true)) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $query = Expense::with(['category', 'department', 'user'])->latest('date');

        if ($this->from) {
            $query->whereDate('date', '>=', Carbon::parse($this->from));
        }

        if ($this->to) {
            $query->whereDate('date', '<=', Carbon::parse($this->to));
        }

        if ($this->categoryId) {
            $query->where('category_id', $this->categoryId);
        }

        if ($this->departmentId) {
            $query->where('department_id', $this->departmentId);
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        return view('livewire.expense.list', [
            'expenses' => $query->paginate($this->perPage),
            'categories' => ExpenseCategory::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
        ]);
    }
}
