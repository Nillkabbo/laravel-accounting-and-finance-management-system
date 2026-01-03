<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BackupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->seed([
            RoleSeeder::class,
            PermissionSeeder::class,
        ]);
    }

    public function test_super_admin_can_create_backup(): void
    {
        $user = $this->superAdmin();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/backups');

        $response->assertCreated()
            ->assertJsonPath('data.status', 'completed');

        $filePath = $response->json('data.file_path');

        $this->assertNotEmpty($filePath);
        Storage::disk('local')->assertExists($filePath);

        $this->assertDatabaseHas('backups', [
            'id' => $response->json('data.id'),
            'status' => 'completed',
        ]);
    }

    public function test_super_admin_can_list_backups(): void
    {
        $user = $this->superAdmin();
        Sanctum::actingAs($user);

        $this->postJson('/api/backups')->assertCreated();
        $this->postJson('/api/backups')->assertCreated();

        $this->getJson('/api/backups')->assertOk()
            ->assertJsonCount(2, 'data.data');
    }

    private function superAdmin(): User
    {
        $role = Role::where('slug', 'super-admin')->first();
        $user = User::factory()->create();
        $user->roles()->syncWithoutDetaching([$role->id]);

        return $user;
    }
}
