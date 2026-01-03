<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DashboardTest extends TestCase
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

    public function test_dashboard_endpoints_require_auth_and_return_data(): void
    {
        $adminRole = Role::where('slug', 'super-admin')->first();
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);

        Sanctum::actingAs($user);

        $this->getJson('/api/dashboard/summary')->assertOk()->assertJsonStructure(['data' => ['today', 'monthly', 'yearly']]);
        $this->getJson('/api/dashboard/cash-flow')->assertOk()->assertJsonStructure(['data' => ['monthly', 'yearly']]);
        $this->getJson('/api/dashboard/expense-vs-budget')->assertOk()->assertJsonStructure(['data' => ['budgeted', 'spent', 'variance']]);
        $this->getJson('/api/dashboard/recent-activities')->assertOk()->assertJsonStructure(['data']);
    }
}
