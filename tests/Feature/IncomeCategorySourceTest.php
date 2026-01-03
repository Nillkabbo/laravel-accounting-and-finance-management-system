<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class IncomeCategorySourceTest extends TestCase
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

    public function test_super_admin_can_manage_income_categories_and_sources(): void
    {
        $role = Role::where('slug', 'super-admin')->first();
        $user = User::factory()->create();
        $user->roles()->attach($role);

        Sanctum::actingAs($user);

        $catResponse = $this->postJson('/api/income-categories', [
            'name' => 'Services',
            'description' => 'Consulting services',
        ]);
        $catResponse->assertCreated();

        $srcResponse = $this->postJson('/api/income-sources', [
            'name' => 'Stripe',
            'type' => 'gateway',
        ]);
        $srcResponse->assertCreated();

        $categoryId = $catResponse->json('data.id');
        $sourceId = $srcResponse->json('data.id');

        $this->putJson("/api/income-categories/{$categoryId}", ['description' => 'Updated'])->assertOk();
        $this->putJson("/api/income-sources/{$sourceId}", ['contact_info' => 'stripe@example.com'])->assertOk();

        $this->deleteJson("/api/income-sources/{$sourceId}")->assertOk();
        $this->deleteJson("/api/income-categories/{$categoryId}")->assertOk();
    }
}
