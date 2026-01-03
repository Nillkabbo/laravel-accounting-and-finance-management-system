<?php

namespace App\Services;

use App\Models\Backup;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\Process\Process;

class RestoreService
{
    public function restore(Backup $backup): void
    {
        if ($backup->status !== Backup::STATUS_COMPLETED) {
            throw new RuntimeException('Only completed backups can be restored.');
        }

        $disk = Storage::disk('local');

        if (!$disk->exists($backup->file_path)) {
            throw new RuntimeException('Backup file is missing.');
        }

        Artisan::call('down');

        try {
            $this->applyBackup($backup, $disk);
        } finally {
            Artisan::call('up');
        }
    }

    protected function applyBackup(Backup $backup, $disk): void
    {
        $driver = config('database.default');

        match ($driver) {
            'sqlite' => $this->restoreSqlite($backup, $disk),
            'pgsql' => $this->restorePostgres($backup, $disk),
            default => $this->restoreGeneric($backup, $disk),
        };
    }

    protected function restoreSqlite(Backup $backup, $disk): void
    {
        $database = config('database.connections.sqlite.database')
            ?? database_path('database.sqlite');

        if ($database === ':memory:') {
            return;
        }

        DB::disconnect();
        File::copy($disk->path($backup->file_path), $database);
        DB::reconnect();
    }

    protected function restorePostgres(Backup $backup, $disk): void
    {
        $connection = config('database.connections.' . config('database.default'));
        $path = $disk->path($backup->file_path);

        $process = new Process([
            'pg_restore',
            '--clean',
            '--no-owner',
            '-h', $connection['host'] ?? '127.0.0.1',
            '-p', (string) ($connection['port'] ?? 5432),
            '-U', $connection['username'],
            '-d', $connection['database'],
            $path,
        ]);

        if (!empty($connection['password'])) {
            $process->setEnv(['PGPASSWORD' => $connection['password']]);
        }

        $process->setWorkingDirectory(base_path());
        $process->run();

        if (!$process->isSuccessful()) {
            throw new RuntimeException('pg_restore failed: ' . $process->getErrorOutput());
        }
    }

    protected function restoreGeneric(Backup $backup, $disk): void
    {
        $path = $disk->path($backup->file_path);

        File::copy($path, database_path('database.sqlite'));
    }
}
