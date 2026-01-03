<?php

namespace App\Http\Livewire\Settings;

use App\Models\ActivityLog;
use Livewire\Component;
use Livewire\WithPagination;

class AuditLogList extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'tailwind';

    public ?string $search = null;
    public ?string $actionFilter = null;

    public function updating($name): void
    {
        if (in_array($name, ['search', 'actionFilter'], true)) {
            $this->resetPage();
        }
    }

    public function render()
    {
        $query = ActivityLog::with('user')->orderByDesc('created_at');

        if ($this->search) {
            $query->whereHas('user', fn ($sub) => $sub->where('name', 'like', '%'.$this->search.'%'));
        }

        if ($this->actionFilter) {
            $query->where('action', 'like', '%'.$this->actionFilter.'%');
        }

        $logs = $query->paginate(12);

        return view('livewire.settings.audit-log-list', [
            'logs' => $logs,
        ]);
    }
}
