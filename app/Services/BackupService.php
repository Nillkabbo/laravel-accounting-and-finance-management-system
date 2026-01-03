<?php

namespace App\Services;

use App\Models\Backup;
use App\Repositories\BackupRepository;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\Process\Process;

class BackupService extends BaseService
{
    public function __construct(BackupRepository $repository)
    {
        parent::__construct($repository);
    }

    public function createBackup(string $type = Backup::TYPE_MANUAL, ?int $requestedBy = null): Backup
    {
        $createdBy = $requestedBy ?? Auth::id();
        $disk = Storage::disk('local');
        $path = $this->buildPath($type);
        $backup = $this->repository->create([
            'file_name' => basename($path),
            'file_path' => $path,
            'file_size' => 0,
            'type' => $type,
            'status' => Backup::STATUS_PENDING,
            'created_by' => $createdBy,
        ]);

        try {
            $this->ensureDirectory($disk);
            $this->writeDump($path);
            $size = $disk->size($path);

            $backup = $this->repository->update($backup, [
                'status' => Backup::STATUS_COMPLETED,
                'file_size' => $size,
            ]);
        } catch (\Throwable $exception) {
            $this->repository->update($backup, [
                'status' => Backup::STATUS_FAILED,
            ]);

            throw $exception;
        }

        return $this->repository->find($backup->id);
    }

    public function paginateBackups(int $perPage = 15)
    {
        return $this->repository->latestPaginated($perPage);
    }

    protected function buildPath(string $type): string
    {
        $slug = Str::slug($type ?: Backup::TYPE_MANUAL);
        $timestamp = now()->format('YmdHis');

        return "backups/{$slug}-{$timestamp}.sql";
    }

    protected function ensureDirectory($disk): void
    {
        if (!$disk->exists('backups')) {
            $disk->makeDirectory('backups');
        }
    }

    protected function writeDump(string $path): void
    {
        $driver = config('database.default');
        $disk = Storage::disk('local');
        $target = $disk->path($path);

        match ($driver) {
            'sqlite' => $this->copySqlite($target),
            'pgsql' => $this->runPgDump($target),
            default => File::put($target, $this->dumpGeneric()),
        };
    }

    protected function copySqlite(string $target): void
    {
        $database = config('database.connections.sqlite.database')
            ?? database_path('database.sqlite');

        if ($database === ':memory:') {
            $this->dumpInMemoryDatabase($target);

            return;
        }

        DB::disconnect();
        File::copy($database, $target);
        DB::reconnect();
    }

    protected function dumpInMemoryDatabase(string $target): void
    {
        $tables = collect(DB::select("SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%'"))
            ->pluck('name')
            ->filter();

        $payload = [];

        foreach ($tables as $table) {
            $payload[$table] = DB::table($table)
                ->get()
                ->map(fn ($row) => (array) $row)
                ->all();
        }

        File::put($target, json_encode([
            'dumped_at' => now()->toIsoString(),
            'driver' => 'sqlite',
            'tables' => $payload,
        ]));
    }

    protected function runPgDump(string $target): void
    {
        $connection = config('database.connections.' . config('database.default'));

        $process = new Process([
            'pg_dump',
            '-h', $connection['host'] ?? '127.0.0.1',
            '-p', (string) ($connection['port'] ?? 5432),
            '-U', $connection['username'],
            '-F', 'c',
            '-b',
            '-f', $target,
            $connection['database'],
        ]);

        if (!empty($connection['password'])) {
            $process->setEnv(['PGPASSWORD' => $connection['password']]);
        }

        $process->setWorkingDirectory(base_path());
        $process->run();

        if (!$process->isSuccessful()) {
            throw new RuntimeException('pg_dump failed: ' . $process->getErrorOutput());
        }
    }

    protected function dumpGeneric(): string
    {
        return json_encode([
            'dumped_at' => now()->toIsoString(),
            'driver' => config('database.default'),
        ]);
    }
}
