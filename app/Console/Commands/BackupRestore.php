<?php

namespace App\Console\Commands;

use App\Models\Backup;
use App\Services\RestoreService;
use Illuminate\Console\Command;

class BackupRestore extends Command
{
    protected $signature = 'backup:restore {backup_id}';

    protected $description = 'Restore the database from a backup';

    public function handle(RestoreService $restoreService): int
    {
        $backup = Backup::findOrFail($this->argument('backup_id'));
        $restoreService->restore($backup);

        $this->info('Restore completed successfully.');

        return 0;
    }
}
