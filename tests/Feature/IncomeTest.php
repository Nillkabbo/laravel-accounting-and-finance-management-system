<?php

namespace Tests\Feature;

use App\Models\IncomeCategory;
use App\Models\IncomeSource;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class IncomeTest extends TestCase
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

    public function test_super_admin_income_crud_and_filters(): void
    {
        $role = Role::where('slug', 'super-admin')->first();
        $user = User::factory()->create();
        $user->roles()->attach($role);

        Sanctum::actingAs($user);

        $category = IncomeCategory::create(['name' => 'Consulting']);
        $source = IncomeSource::create(['name' => 'Stripe']);

        $response = $this->postJson('/api/incomes', [
            'date' => now()->toDateString(),
            'amount' => 1234.56,
            'category_id' => $category->id,
            'source_id' => $source->id,
            'notes' => 'Sample income',
        ]);

        $response->assertCreated()->assertJsonStructure(['data' => ['id']]);

        $incomeId = $response->json('data.id');

        $this->putJson("/api/incomes/{$incomeId}", ['notes' => 'Updated'])->assertOk();

        $this->getJson('/api/incomes')->assertOk();

        $this->getJson('/api/incomes?from=' . now()->subDay()->toDateString())->assertOk();

        $this->deleteJson("/api/incomes/{$incomeId}")->assertOk();
    }
}
