<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\ExpenseCategory;
use App\Models\IncomeCategory;
use App\Models\IncomeSource;
use App\Models\JournalEntry;
use App\Models\Role;
use App\Models\SalaryStructure;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AutoPostingTest extends TestCase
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

    public function test_income_creation_triggers_journal_entry(): void
    {
        Sanctum::actingAs($this->superAdmin());

        $category = IncomeCategory::create(['name' => 'Consulting', 'description' => '']);
        $source = IncomeSource::create(['name' => 'Stripe', 'type' => 'gateway']);

        $amount = 1800;

        $response = $this->postJson('/api/incomes', [
            'date' => now()->toDateString(),
            'amount' => $amount,
            'category_id' => $category->id,
            'source_id' => $source->id,
            'notes' => 'Monthly retainer',
        ]);

        $response->assertCreated();

        $entryDescription = "Income #{$response->json('data.id')}";
        $this->assertDatabaseHas('journal_entries', ['description' => $entryDescription]);

        $entryId = JournalEntry::where('description', $entryDescription)->value('id');

        $this->assertDatabaseHas('journal_entry_items', [
            'journal_entry_id' => $entryId,
            'debit' => number_format($amount, 2, '.', ''),
        ]);
        $this->assertDatabaseHas('journal_entry_items', [
            'journal_entry_id' => $entryId,
            'credit' => number_format($amount, 2, '.', ''),
        ]);
    }

    public function test_expense_creation_generates_journal_entry(): void
    {
        Sanctum::actingAs($this->superAdmin());

        $category = ExpenseCategory::create(['name' => 'Office Supplies', 'description' => '']);
        $department = Department::create(['name' => 'Operations', 'code' => 'OPS']);

        $amount = 950;

        $response = $this->postJson('/api/expenses', [
            'date' => now()->toDateString(),
            'amount' => $amount,
            'category_id' => $category->id,
            'department_id' => $department->id,
            'description' => 'Printer toner',
            'status' => 'approved',
        ]);

        $response->assertCreated();

        $entryDescription = 'Printer toner';
        $this->assertDatabaseHas('journal_entries', ['description' => $entryDescription]);

        $entryId = JournalEntry::where('description', $entryDescription)->value('id');

        $this->assertDatabaseHas('journal_entry_items', [
            'journal_entry_id' => $entryId,
            'debit' => number_format($amount, 2, '.', ''),
        ]);
        $this->assertDatabaseHas('journal_entry_items', [
            'journal_entry_id' => $entryId,
            'credit' => number_format($amount, 2, '.', ''),
        ]);
    }

    public function test_payroll_generation_posts_journal_entry(): void
    {
        $admin = $this->superAdmin();
        Sanctum::actingAs($admin);

        $department = Department::create(['name' => 'Finance', 'code' => 'FIN']);
        $employee = Employee::create([
            'user_id' => $admin->id,
            'employee_id' => 'E-100',
            'department_id' => $department->id,
            'hire_date' => now()->toDateString(),
        ]);

        SalaryStructure::create([
            'employee_id' => $employee->id,
            'type' => 'fixed',
            'base_salary' => 4200,
        ]);

        $response = $this->postJson("/api/employees/{$employee->id}/payrolls", [
            'month' => now()->month,
            'year' => now()->year,
        ]);

        $response->assertCreated();

        $entryDescription = "Payroll #{$response->json('data.id')}";
        $this->assertDatabaseHas('journal_entries', ['description' => $entryDescription]);

        $entryId = JournalEntry::where('description', $entryDescription)->value('id');

        $this->assertDatabaseHas('journal_entry_items', [
            'journal_entry_id' => $entryId,
            'debit' => number_format(4200, 2, '.', ''),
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
