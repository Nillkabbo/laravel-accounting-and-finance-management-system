<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Role;
use App\Models\SalaryStructure;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PayrollTest extends TestCase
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

    public function test_payroll_generation_with_salary_structure(): void
    {
        $role = Role::where('slug', 'super-admin')->first();
        $user = User::factory()->create();
        $user->roles()->attach($role);

        Sanctum::actingAs($user);

        $department = Department::create(['name' => 'Ops', 'code' => 'OPS']);
        $employee = Employee::create([
            'user_id' => $user->id,
            'employee_id' => 'E-1',
            'department_id' => $department->id,
            'hire_date' => now()->toDateString(),
        ]);

        SalaryStructure::create([
            'employee_id' => $employee->id,
            'type' => 'fixed',
            'base_salary' => 4000,
        ]);

        $this->postJson("/api/employees/{$employee->id}/payrolls", [
            'month' => now()->month,
            'year' => now()->year,
        ])->assertCreated()
            ->assertJsonStructure(['data' => ['items']]);
    }
}
