<?php

namespace App\Http\Livewire\Accounting;

use App\Models\ChartOfAccount;
use App\Repositories\GeneralLedgerRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;
use Livewire\WithPagination;

class LedgerActivity extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'tailwind';

    public ?int $accountId = null;
    public ?string $from = null;
    public ?string $to = null;
    public string $search = '';
    public int $perPage = 12;

    protected GeneralLedgerRepository $repository;

    public function mount(GeneralLedgerRepository $repository): void
    {
        $this->repository = $repository;
    }

    public function updating($name): void
    {
        if (in_array($name, ['accountId', 'from', 'to', 'search', 'perPage'], true)) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $ledgerExists = $this->ledgerTableExists();

        $entries = $ledgerExists
            ? $this->queryEntries()->paginate($this->perPage)
            : $this->emptyPaginator();

        $accounts = $ledgerExists
            ? ChartOfAccount::orderBy('code')->get()
            : collect();

        return view('livewire.accounting.ledger-activity', [
            'entries' => $entries,
            'accounts' => $accounts,
            'ledgerExists' => $ledgerExists,
        ]);
    }

    protected function queryEntries()
    {
        return $this->repository->query()
            ->with('chartOfAccount')
            ->when($this->accountId, fn ($query) => $query->where('chart_of_account_id', $this->accountId))
            ->when($this->from, fn ($query) => $query->whereDate('date', '>=', $this->from))
            ->when($this->to, fn ($query) => $query->whereDate('date', '<=', $this->to))
            ->when($this->search, fn ($query) => $query->whereHas('chartOfAccount', fn ($sub) => $sub->where('name', 'like', '%'.$this->search.'%')->orWhere('code', 'like', '%'.$this->search.'%')))
            ->orderByDesc('date')
            ->orderByDesc('id');
    }

    protected function ledgerTableExists(): bool
    {
        return Schema::hasTable($this->repository->getModel()->getTable());
    }

    protected function emptyPaginator(): LengthAwarePaginator
    {
        return new LengthAwarePaginator(
            collect(),
            0,
            $this->perPage,
            LengthAwarePaginator::resolveCurrentPage(),
            [
                'path' => Request::url(),
                'pageName' => 'page',
            ]
        );
    }
}
