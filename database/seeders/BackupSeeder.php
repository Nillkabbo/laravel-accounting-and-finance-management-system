<?php

namespace Database\Seeders;

use App\Models\Backup;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class BackupSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        if (!Schema::hasTable((new Backup())->getTable())) {
            return;
        }

        $user = User::first();

        Backup::updateOrCreate([
            'file_name' => 'manual-20260103.sql',
        ], [
            'file_path' => 'backups/manual-20260103.sql',
            'file_size' => 1024 * 1024,
            'type' => Backup::TYPE_MANUAL,
            'status' => Backup::STATUS_COMPLETED,
            'created_by' => $user?->id,
        ]);

        Backup::updateOrCreate([
            'file_name' => 'scheduled-20260102.sql',
        ], [
            'file_path' => 'backups/scheduled-20260102.sql',
            'file_size' => 2048 * 1024,
            'type' => Backup::TYPE_SCHEDULED,
            'status' => Backup::STATUS_FAILED,
            'created_by' => $user?->id,
        ]);

        Backup::updateOrCreate([
            'file_name' => 'manual-20260101.sql',
        ], [
            'file_path' => 'backups/manual-20260101.sql',
            'file_size' => 512 * 1024,
            'type' => Backup::TYPE_MANUAL,
            'status' => Backup::STATUS_PENDING,
            'created_by' => $user?->id,
        ]);
    }
}
