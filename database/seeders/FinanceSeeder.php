<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\BudgetItem;
use App\Models\ChartOfAccount;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Income;
use App\Models\IncomeCategory;
use App\Models\IncomeSource;
use App\Models\Payroll;
use App\Models\SalaryStructure;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class FinanceSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        if (!Schema::hasTable((new Income())->getTable())) {
            return;
        }

        $user = User::firstOr(function () {
            return User::factory()->create();
        });

        $incomeCategory = IncomeCategory::firstOrCreate(['name' => 'Consulting Services']);
        $incomeSource = IncomeSource::firstOrCreate(['name' => 'Stripe Gateway']);
        Income::updateOrCreate([
            'date' => now()->subDays(5)->toDateString(),
            'amount' => 4200,
            'category_id' => $incomeCategory->id,
            'source_id' => $incomeSource->id,
            'user_id' => $user->id,
        ], [
            'notes' => 'Consulting retainer',
        ]);

        $expenseCategory = ExpenseCategory::firstOrCreate(['name' => 'Office Supplies']);
        $department = Department::firstOrCreate(['name' => 'Operations'], ['code' => 'OPS']);
        Expense::updateOrCreate([
            'date' => now()->subDays(3)->toDateString(),
            'amount' => 890,
            'category_id' => $expenseCategory->id,
            'department_id' => $department->id,
            'user_id' => $user->id,
        ], [
            'description' => 'New office chairs',
            'status' => 'approved',
        ]);

        $employee = Employee::firstOrCreate([
            'employee_id' => 'EMP-001',
        ], [
            'user_id' => $user->id,
            'department_id' => $department->id,
            'hire_date' => now()->subYears(2)->toDateString(),
            'status' => 'active',
        ]);

        SalaryStructure::updateOrCreate([
            'employee_id' => $employee->id,
            'type' => 'fixed',
        ], [
            'base_salary' => 6000,
            'hourly_rate' => 0,
        ]);

        if (Schema::hasTable((new Payroll())->getTable())) {
            Payroll::updateOrCreate([
                'employee_id' => $employee->id,
                'period_month' => now()->month,
                'period_year' => now()->year,
            ], [
                'gross_salary' => 6000,
                'net_salary' => 5200,
                'status' => 'paid',
            ]);
        }

        if (Schema::hasTable((new Budget())->getTable())) {
            $budget = Budget::updateOrCreate([
                'name' => 'Marketing Q1',
                'department_id' => $department->id,
                'period_month' => now()->month,
                'period_year' => now()->year,
            ], [
                'total_amount' => 12000,
                'status' => 'approved',
                'user_id' => $user->id,
                'notes' => 'Covers campaigns and events.',
            ]);

            $chartAccount = ChartOfAccount::where('code', '4010')->first();

            if ($chartAccount) {
                BudgetItem::updateOrCreate([
                    'budget_id' => $budget->id,
                    'chart_of_account_id' => $chartAccount->id,
                ], [
                    'allocated_amount' => 6000,
                    'notes' => 'Digital campaigns',
                ]);
            }

            $opsBudget = Budget::updateOrCreate([
                'name' => 'Operations Q1',
                'department_id' => $department->id,
                'period_month' => now()->month,
                'period_year' => now()->year,
            ], [
                'total_amount' => 8000,
                'status' => 'planned',
                'user_id' => $user->id,
                'notes' => 'Facilities and support.',
            ]);

            $opsAccount = ChartOfAccount::where('code', '5010')->first();

            if ($opsAccount) {
                BudgetItem::updateOrCreate([
                    'budget_id' => $opsBudget->id,
                    'chart_of_account_id' => $opsAccount->id,
                ], [
                    'allocated_amount' => 4000,
                    'notes' => 'Facility costs',
                ]);
            }
        }
    }
}
