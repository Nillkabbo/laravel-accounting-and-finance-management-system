<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\LoginHistory;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RoleSeeder::class,
            PermissionSeeder::class,
        ]);
    }

    public function test_super_admin_can_view_audit_streams(): void
    {
        $role = Role::where('slug', 'super-admin')->first();
        $user = User::factory()->create();
        $user->roles()->attach($role);

        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'test.action',
            'model_type' => 'Test',
            'model_id' => 1,
            'old_values' => ['foo' => 'bar'],
            'new_values' => ['foo' => 'baz'],
        ]);

        LoginHistory::create([
            'user_id' => $user->id,
            'ip_address' => '127.0.0.1',
            'login_at' => Carbon::now(),
        ]);

        Sanctum::actingAs($user);

        $this->getJson('/api/audit/logs')->assertOk();
        $this->getJson('/api/audit/login-history')->assertOk();
        $this->getJson('/api/audit/data-changes')->assertOk();
    }
}
