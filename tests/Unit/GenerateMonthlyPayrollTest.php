<?php

namespace Tests\Unit;

use App\Jobs\GenerateMonthlyPayroll;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\SalaryStructure;
use App\Models\User;
use App\Services\PayrollService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\Adapter\Phpunit\MockeryPHPUnitIntegration;
use Mockery\MockInterface;
use Tests\TestCase;

class GenerateMonthlyPayrollTest extends TestCase
{
    use RefreshDatabase;
    use MockeryPHPUnitIntegration;

    public function test_job_generates_payroll_for_employees_with_salary_structures(): void
    {
        $department = Department::create(['name' => 'Finance', 'code' => 'FIN']);
        $user = User::factory()->create();

        $employee = Employee::create([
            'user_id' => $user->id,
            'employee_id' => 'E-100',
            'department_id' => $department->id,
            'hire_date' => now()->toDateString(),
        ]);

        SalaryStructure::create([
            'employee_id' => $employee->id,
            'type' => 'fixed',
            'base_salary' => 3500,
        ]);

        $month = 8;
        $year = 2025;

        $payrollService = $this->mock(PayrollService::class, function (MockInterface $mock) use ($employee, $month, $year) {
            $mock->shouldReceive('generate')
                ->once()
                ->withArgs(function (Employee $subject, int $receivedMonth, int $receivedYear) use ($employee, $month, $year) {
                    return $subject->is($employee) && $receivedMonth === $month && $receivedYear === $year;
                })
                ->andReturn(new Payroll());
        });

        $job = new GenerateMonthlyPayroll($month, $year);
        $job->handle($payrollService);
    }
}
