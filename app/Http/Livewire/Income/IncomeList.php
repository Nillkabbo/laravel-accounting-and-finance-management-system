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

    public ?string $from = null;
    public ?string $to = null;
    public ?int $categoryId = null;
    public ?int $sourceId = null;
    public int $perPage = 10;

    protected $queryString = [
        'from' => ['except' => ''],
        'to' => ['except' => ''],
        'categoryId' => ['except' => ''],
        'sourceId' => ['except' => ''],
        'perPage' => ['except' => 10],
    ];

    protected $listeners = ['incomeCreated' => '$refresh', 'incomeUpdated' => '$refresh'];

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
