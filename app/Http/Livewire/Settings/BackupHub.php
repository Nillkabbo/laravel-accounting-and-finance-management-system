<?php

namespace App\Http\Livewire\Settings;

use App\Models\Backup;
use App\Services\BackupService;
use App\Services\RestoreService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;

class BackupHub extends Component
{
    use WithPagination;

    protected string $paginationTheme = 'tailwind';

    public bool $creating = false;
    public bool $restoring = false;
    public ?int $restoreId = null;
    public ?string $statusMessage = null;

    protected BackupService $backupService;
    protected RestoreService $restoreService;

    public function mount(BackupService $backupService, RestoreService $restoreService): void
    {
        $this->backupService = $backupService;
        $this->restoreService = $restoreService;
    }

    public function render()
    {
        $backupsExist = $this->backupsTableExists();

        $backups = $backupsExist
            ? $this->backupService->paginateBackups(12)
            : $this->emptyPaginator();

        return view('livewire.settings.backup-hub', [
            'backups' => $backups,
            'backupsExist' => $backupsExist,
        ]);
    }

    public function createBackup(): void
    {
        if (!$this->backupsTableExists()) {
            $this->statusMessage = 'Backups table is not yet migrated.';
            return;
        }

        $this->statusMessage = null;
        $this->creating = true;

        try {
            $backup = $this->backupService->createBackup(Backup::TYPE_MANUAL, Auth::id());
            $this->statusMessage = "Backup {$backup->file_name} completed.";
            $this->resetPage();
        } catch (\Throwable $exception) {
            $this->statusMessage = 'Backup failed: '.$exception->getMessage();
        } finally {
            $this->creating = false;
        }
    }

    public function confirmRestore(int $backupId): void
    {
        $this->restoreId = $backupId;
    }

    public function performRestore(): void
    {
        if (!$this->restoreId) {
            return;
        }

        if (!$this->backupsTableExists()) {
            $this->statusMessage = 'Backups table is not yet migrated.';
            $this->restoring = false;
            $this->restoreId = null;
            return;
        }

        $this->statusMessage = null;
        $this->restoring = true;

        try {
            $backup = Backup::findOrFail($this->restoreId);
            $this->restoreService->restore($backup);
            $this->statusMessage = 'Restore completed; the app briefly entered maintenance mode.';
        } catch (\Throwable $exception) {
            $this->statusMessage = 'Restore failed: '.$exception->getMessage();
        } finally {
            $this->restoring = false;
            $this->restoreId = null;
        }
    }

    public function getDownloadUrl(Backup $backup): ?string
    {
        if ($backup->status !== Backup::STATUS_COMPLETED) {
            return null;
        }

        return Storage::url($backup->file_path);
    }

    protected function backupsTableExists(): bool
    {
        return Schema::hasTable((new Backup())->getTable());
    }

    protected function emptyPaginator(): LengthAwarePaginator
    {
        return new LengthAwarePaginator([], 0, 12, LengthAwarePaginator::resolveCurrentPage(), [
            'path' => request()->url(),
            'pageName' => 'page',
        ]);
    }
}
