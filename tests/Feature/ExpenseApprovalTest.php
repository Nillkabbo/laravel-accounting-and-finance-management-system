<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\ExpenseApproval;
use App\Models\ExpenseCategory;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ExpenseApprovalTest extends TestCase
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

    public function test_manager_can_approve_and_reject_expense(): void
    {
        $role = Role::where('slug', 'manager')->first();
        $user = User::factory()->create();
        $user->roles()->attach($role);

        Sanctum::actingAs($user);

        $category = ExpenseCategory::create(['name' => 'Travel']);
        $department = Department::create(['name' => 'Ops', 'code' => 'OPS']);

        $expense = Expense::create([
            'date' => now(),
            'amount' => 100,
            'category_id' => $category->id,
            'department_id' => $department->id,
            'user_id' => $user->id,
        ]);

        $this->postJson("/api/expenses/$expense->id/approvals", ['note' => 'Need approval'])->assertCreated();

        $approval = ExpenseApproval::first();

        $this->patchJson("/api/expense-approvals/{$approval->id}/approve", ['note' => 'Looks good'])->assertOk();

        $this->patchJson("/api/expense-approvals/{$approval->id}/reject", ['note' => 'Actually no'])->assertOk();
    }
}
