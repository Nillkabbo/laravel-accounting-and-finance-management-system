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

class EmployeeTest extends TestCase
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

    public function test_admin_manages_employees_and_salary_structure(): void
    {
        $role = Role::where('slug', 'super-admin')->first();
        $user = User::factory()->create();
        $user->roles()->attach($role);

        Sanctum::actingAs($user);

        $department = Department::create(['name' => 'HR', 'code' => 'HR']);
        $employeeResponse = $this->postJson('/api/employees', [
            'user_id' => $user->id,
            'employee_id' => 'EMP-100',
            'department_id' => $department->id,
            'hire_date' => now()->toDateString(),
        ]);

        $employeeResponse->assertCreated()->assertJsonStructure(['data' => ['id']]);
        $employeeId = $employeeResponse->json('data.id');

        $salaryResponse = $this->postJson("/api/employees/{$employeeId}/salary-structures", [
            'type' => 'fixed',
            'base_salary' => 5000,
        ]);

        $salaryResponse->assertCreated()->assertJsonStructure(['data' => ['id']]);

        $salaryId = $salaryResponse->json('data.id');
        $this->getJson("/api/salary-structures/{$salaryId}")->assertOk();

        $this->putJson("/api/employees/{$employeeId}", ['status' => 'inactive'])->assertOk();
        $this->deleteJson("/api/employees/{$employeeId}")->assertOk();
    }
}
