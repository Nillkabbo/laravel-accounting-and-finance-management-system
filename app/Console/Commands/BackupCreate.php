<?php

namespace App\Console\Commands;

use App\Models\Backup;
use App\Services\BackupService;
use Illuminate\Console\Command;

class BackupCreate extends Command
{
    protected $signature = 'backup:create {type=manual} {--user=}';

    protected $description = 'Create a new database backup';

    public function handle(BackupService $backupService): int
    {
        $type = $this->argument('type') ?: Backup::TYPE_MANUAL;
        $requestedBy = $this->option('user');
        $backup = $backupService->createBackup($type, $requestedBy ? (int) $requestedBy : null);

        $this->info(sprintf('Backup %s stored at %s', $backup->id, $backup->file_path));

        return 0;
    }
}
