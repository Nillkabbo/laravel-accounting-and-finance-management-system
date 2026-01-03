<?php

namespace App\Http\Livewire\Accounting;

use App\Models\ChartOfAccount;
use Livewire\Component;
use Livewire\WithPagination;

class ChartOfAccountList extends Component
{
    use WithPagination;

    public ?string $search = null;
    public int $perPage = 15;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = ChartOfAccount::with('accountType');

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%')
                ->orWhere('code', 'like', '%' . $this->search . '%');
        }

        $accounts = $query->orderBy('code')->paginate($this->perPage);

        return view('livewire.accounting.chart-of-account-list', [
            'accounts' => $accounts,
        ]);
    }
}
