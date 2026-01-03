<?php

namespace Tests\Feature;

use App\Models\ChartOfAccount;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Income;
use App\Models\IncomeCategory;
use App\Models\IncomeSource;
use App\Models\Role;
use App\Models\SalaryStructure;
use App\Models\User;
use App\Services\PayrollService;
use Database\Seeders\ChartOfAccountSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ReportTest extends TestCase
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

    public function test_reports_endpoints_return_aggregated_data(): void
    {
        $role = Role::where('slug', 'super-admin')->first();
        $user = User::factory()->create();
        $user->roles()->attach($role);

        Sanctum::actingAs($user);

        $incomeCategory = IncomeCategory::create(['name' => 'Consulting']);
        $incomeSource = IncomeSource::create(['name' => 'Stripe']);
        Income::create([
            'date' => now()->toDateString(),
            'amount' => 1500,
            'category_id' => $incomeCategory->id,
            'source_id' => $incomeSource->id,
            'user_id' => $user->id,
        ]);

        $department = Department::create(['name' => 'Ops', 'code' => 'OPS']);
        $expenseCategory = ExpenseCategory::create(['name' => 'Operations']);
        Expense::create([
            'date' => now()->toDateString(),
            'amount' => 600,
            'category_id' => $expenseCategory->id,
            'department_id' => $department->id,
            'user_id' => $user->id,
            'description' => 'Office supplies',
            'status' => 'approved',
        ]);

        $employee = Employee::create([
            'user_id' => $user->id,
            'employee_id' => 'EMP-RO-1',
            'department_id' => $department->id,
            'hire_date' => now()->toDateString(),
        ]);

        $salaryStructure = SalaryStructure::create([
            'employee_id' => $employee->id,
            'type' => 'fixed',
            'base_salary' => 3000,
        ]);

        app(PayrollService::class)->generate($employee, now()->month, now()->year, $user->id);

        $chartAccountId = ChartOfAccount::where('code', '5010')->value('id');
        $budgetResponse = $this->postJson('/api/budgets', [
            'name' => 'Monthly Ops',
            'department_id' => $department->id,
            'period_month' => now()->month,
            'period_year' => now()->year,
            'status' => 'planned',
            'items' => [
                [
                    'chart_of_account_id' => $chartAccountId,
                    'allocated_amount' => 500,
                ],
            ],
        ]);

        $budgetResponse->assertCreated();

        $from = Carbon::now()->subMonth()->toDateString();
        $to = Carbon::now()->toDateString();

        $this->getJson("/api/reports/income?from={$from}&to={$to}")
            ->assertOk()
            ->assertJsonStructure(['data' => ['monthly', 'yearly', 'by_category', 'by_source']]);

        $this->getJson("/api/reports/expense?from={$from}&to={$to}")
            ->assertOk()
            ->assertJsonStructure(['data' => ['monthly', 'yearly', 'by_category', 'by_department', 'by_status']]);

        $this->getJson("/api/reports/payroll")
            ->assertOk()
            ->assertJsonStructure(['data' => ['monthly', 'yearly', 'by_employee', 'by_status']]);

        $budgetId = $budgetResponse->json('data.id');
        $this->getJson("/api/reports/budget?department_id={$department->id}")
            ->assertOk()
            ->assertJsonPath('data.0.budget.id', $budgetId);

        $this->getJson("/api/reports/statements")
            ->assertOk()
            ->assertJsonStructure(['data' => ['profit_loss', 'balance_sheet']]);
    }
}
