<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UserManagementTest extends TestCase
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

    public function test_admin_can_manage_users(): void
    {
        $adminRole = Role::where('slug', 'super-admin')->first();
        $admin = User::factory()->create();
        $admin->roles()->attach($adminRole);

        Sanctum::actingAs($admin, ['*']);

        $this->getJson('/api/users')->assertOk();

        $response = $this->postJson('/api/users', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'roles' => ['viewer'],
        ]);

        $response->assertCreated();

        $user = User::where('email', 'jane@example.com')->firstOrFail();

        $this->putJson("/api/users/{$user->id}", [
            'name' => 'Jane Updated',
            'roles' => ['accountant'],
        ])->assertOk();

        $this->deleteJson("/api/users/{$user->id}")->assertOk();
    }

    public function test_non_admin_cannot_create_users(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user, []);

        $this->postJson('/api/users', [
            'name' => 'Blocked',
            'email' => 'blocked@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertForbidden();
    }
}
