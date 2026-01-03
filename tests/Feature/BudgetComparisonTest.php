<?php

namespace Tests\Feature;

use App\Jobs\CheckBudgetAlerts;
use App\Models\ChartOfAccount;
use App\Models\Department;
use App\Models\ExpenseCategory;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\ChartOfAccountSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BudgetComparisonTest extends TestCase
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

    public function test_comparison_endpoint_reports_actuals_and_triggers_alerts(): void
    {
        $role = Role::where('slug', 'super-admin')->first();
        $user = User::factory()->create();
        $user->roles()->attach($role);

        Sanctum::actingAs($user);

        $department = Department::create(['name' => 'Strategy', 'code' => 'STRAT']);
        $category = ExpenseCategory::create(['name' => 'Operations']);

        $chartAccount = ChartOfAccount::where('code', '5010')->first();

        $budgetResponse = $this->postJson('/api/budgets', [
            'name' => 'April Ops',
            'department_id' => $department->id,
            'period_month' => now()->month,
            'period_year' => now()->year,
            'status' => 'planned',
            'items' => [
                [
                    'chart_of_account_id' => $chartAccount->id,
                    'allocated_amount' => 250,
                ],
            ],
        ]);

        $budgetResponse->assertCreated();

        $budgetId = $budgetResponse->json('data.id');

        $this->postJson('/api/expenses', [
            'date' => now()->toDateString(),
            'amount' => 500,
            'category_id' => $category->id,
            'department_id' => $department->id,
            'description' => 'Overspend',
        ])->assertCreated();

        $this->getJson("/api/budget-comparison/{$budgetId}")
            ->assertOk()
            ->assertJsonPath('data.items.0.actual_amount', 500)
            ->assertJsonPath('data.items.0.variance', 250)
            ->assertJsonPath('data.items.0.overspent', true);

        CheckBudgetAlerts::dispatchSync();

        $this->assertDatabaseHas('budget_alerts', [
            'budget_id' => $budgetId,
            'status' => 'open',
        ]);

        $this->getJson('/api/budget-alerts')
            ->assertOk()
            ->assertJsonPath('data.0.status', 'open');
    }
}
