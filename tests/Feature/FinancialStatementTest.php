<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\ExpenseCategory;
use App\Models\IncomeCategory;
use App\Models\IncomeSource;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class FinancialStatementTest extends TestCase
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

    public function test_profit_loss_endpoint_reflects_income_and_expenses(): void
    {
        $admin = $this->superAdmin();
        Sanctum::actingAs($admin);

        $incomeCategory = IncomeCategory::create(['name' => 'Services', 'description' => '']);
        $incomeSource = IncomeSource::create(['name' => 'Stripe', 'type' => 'gateway']);

        $expenseCategory = ExpenseCategory::create(['name' => 'Operations', 'description' => '']);
        $department = Department::create(['name' => 'Ops', 'code' => 'OPS']);

        $incomeAmount = 2000;
        $expenseAmount = 800;

        $this->postJson('/api/incomes', [
            'date' => now()->toDateString(),
            'amount' => $incomeAmount,
            'category_id' => $incomeCategory->id,
            'source_id' => $incomeSource->id,
            'notes' => 'Monthly retainer',
        ])->assertCreated();

        $this->postJson('/api/expenses', [
            'date' => now()->toDateString(),
            'amount' => $expenseAmount,
            'category_id' => $expenseCategory->id,
            'department_id' => $department->id,
            'description' => 'Supplies',
            'status' => 'approved',
        ])->assertCreated();

        $from = now()->startOfMonth()->toDateString();
        $to = now()->endOfMonth()->toDateString();

        $response = $this->getJson("/api/financial-statements/profit-loss?from={$from}&to={$to}");

        $response->assertOk()
            ->assertJson([
                'data' => [
                    'revenue' => $incomeAmount,
                    'expenses' => $expenseAmount,
                    'net_income' => $incomeAmount - $expenseAmount,
                ],
            ]);

        $balanceResponse = $this->getJson("/api/financial-statements/balance-sheet?date=" . now()->toDateString());

        $balanceResponse->assertOk()
            ->assertJson([
                'data' => [
                    'assets' => $incomeAmount - $expenseAmount,
                ],
            ]);
    }

    private function superAdmin(): User
    {
        $role = Role::where('slug', 'super-admin')->first();
        $user = User::factory()->create();

        if ($role) {
            $user->roles()->attach($role);
        }

        return $user;
    }
}
