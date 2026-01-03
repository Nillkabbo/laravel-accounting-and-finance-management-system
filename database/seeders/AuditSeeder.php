<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\AuditLog;
use App\Models\DataChangeLog;
use App\Models\LoginHistory;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class AuditSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $user = User::first();

        if (!$user) {
            return;
        }

        if (Schema::hasTable((new ActivityLog())->getTable())) {
            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'user.login',
                'model_type' => User::class,
                'model_id' => $user->id,
                'meta' => ['ip' => '127.0.0.1', 'device' => 'Mac'],
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Seeder/1.0',
            ]);
        }

        if (Schema::hasTable((new AuditLog())->getTable())) {
            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'budget.updated',
                'model_type' => 'Budget',
                'model_id' => 1,
                'old_values' => ['status' => 'planned'],
                'new_values' => ['status' => 'approved'],
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Seeder/1.0',
            ]);
        }

        if (Schema::hasTable((new DataChangeLog())->getTable())) {
            DataChangeLog::create([
                'user_id' => $user->id,
                'model_type' => 'Expense',
                'model_id' => 1,
                'field_name' => 'amount',
                'old_value' => '700',
                'new_value' => '890',
            ]);
        }

        if (Schema::hasTable((new LoginHistory())->getTable())) {
            LoginHistory::create([
                'user_id' => $user->id,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Seeder/1.0',
                'login_at' => now()->subHour(),
                'logout_at' => now(),
            ]);
        }
    }
}
