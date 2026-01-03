<?php

namespace Tests\Feature;

use App\Models\ChartOfAccount;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\ChartOfAccountSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BudgetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RoleSeeder::class,
            PermissionSeeder::class,
            ChartOfAccountSeeder::class,
        ]);
    }

    public function test_super_admin_can_manage_budgets_and_items(): void
    {
        $adminRole = Role::where('slug', 'super-admin')->first();
        $user = User::factory()->create();
        $user->roles()->attach($adminRole);

        Sanctum::actingAs($user);

        $department = Department::create(['name' => 'Strategy', 'code' => 'STRAT']);

        $account = ChartOfAccount::first();
        $nextAccount = ChartOfAccount::query()->skip(1)->first();

        $createResponse = $this->postJson('/api/budgets', [
            'name' => 'Q1 Strategy',
            'department_id' => $department->id,
            'period_month' => 1,
            'period_year' => now()->year,
            'status' => 'planned',
            'notes' => 'Initial allocation',
            'items' => [
                [
                    'chart_of_account_id' => $account->id,
                    'allocated_amount' => 2500,
                    'notes' => 'Salaries',
                ],
            ],
        ]);

        $createResponse->assertCreated()->assertJsonStructure(['data' => ['id', 'items']]);

        $budgetId = $createResponse->json('data.id');

        $this->getJson("/api/budgets/{$budgetId}")->assertOk()->assertJsonPath('data.items.0.chart_of_account.id', $account->id);

        $this->putJson("/api/budgets/{$budgetId}", [
            'name' => 'Q1 Strategy Updated',
            'items' => [
                [
                    'chart_of_account_id' => $nextAccount->id,
                    'allocated_amount' => 3200,
                ],
            ],
        ])->assertOk()->assertJsonPath('data.total_amount', '3200.00');

        $this->getJson('/api/budgets')->assertOk()->assertJsonPath('data.data.0.name', 'Q1 Strategy Updated');

        $this->deleteJson("/api/budgets/{$budgetId}")->assertOk();
    }
}
