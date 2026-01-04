<?php

namespace Database\Seeders;

use App\Models\Budget;
use App\Models\BudgetItem;
use App\Models\ChartOfAccount;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\GeneralLedger;
use App\Models\Income;
use App\Models\IncomeCategory;
use App\Models\IncomeSource;
use App\Models\JournalEntry;
use App\Models\JournalEntryItem;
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

        // --- 1. SETUP DEPARTMENTS & INCOME CATEGORIES ---
        $deptOps = Department::firstOrCreate(['name' => 'Operations'], ['code' => 'OPS']);
        $deptMkt = Department::firstOrCreate(['name' => 'Marketing'], ['code' => 'MKT']);
        
        $catConsulting = IncomeCategory::firstOrCreate(['name' => 'Consulting Services'], ['description' => 'Professional hours']);
        $catProduct = IncomeCategory::firstOrCreate(['name' => 'Product Sales'], ['description' => 'Digital goods']);

        $sourceStripe = IncomeSource::firstOrCreate(['name' => 'Stripe Gateway']);
        $sourceBank = IncomeSource::firstOrCreate(['name' => 'Direct Transfer']);

        $catOffice = ExpenseCategory::firstOrCreate(['name' => 'Office Supplies']);
        $catSoftware = ExpenseCategory::firstOrCreate(['name' => 'Software Subscriptions']);
        $catRent = ExpenseCategory::firstOrCreate(['name' => 'Rent & Lease']);

        // --- 2. CREATE INCOME + ACCOUNTING ENTRIES ---
        // Scenario A: Consulting Income (Cash)
        $inc1 = Income::create([
            'date' => now()->subDays(10)->toDateString(),
            'amount' => 5000,
            'category_id' => $catConsulting->id,
            'source_id' => $sourceBank->id,
            'user_id' => $user->id,
            'notes' => 'Consulting Project Alpha',
        ]);
        $this->createAccountingEntry(
            $inc1->date, 
            'Income: ' . $inc1->notes, 
            'Income', 
            $inc1->id, 
            '1020', // Dr: Bank
            '4030', // Cr: Consulting Income
            $inc1->amount,
            $user->id
        );

        // Scenario B: Product Sales (Online)
        $inc2 = Income::create([
            'date' => now()->subDays(5)->toDateString(),
            'amount' => 1200,
            'category_id' => $catProduct->id,
            'source_id' => $sourceStripe->id,
            'user_id' => $user->id,
            'notes' => 'E-book Sales Batch 1',
        ]);
        $this->createAccountingEntry(
            $inc2->date, 
            'Income: ' . $inc2->notes, 
            'Income', 
            $inc2->id, 
            '1020', // Dr: Bank
            '4010', // Cr: Sales Revenue
            $inc2->amount,
            $user->id
        );

        // --- 3. CREATE EXPENSES + ACCOUNTING ENTRIES ---
        // Scenario C: Office Rent
        $exp1 = Expense::create([
            'date' => now()->subDays(15)->toDateString(),
            'amount' => 2000,
            'category_id' => $catRent->id,
            'department_id' => $deptOps->id,
            'user_id' => $user->id,
            'description' => 'Monthly Office Rent',
            'status' => 'approved',
        ]);
        $this->createAccountingEntry(
            $exp1->date, 
            'Expense: ' . $exp1->description, 
            'Expense', 
            $exp1->id, 
            '5020', // Dr: Rent Expense
            '1020', // Cr: Bank
            $exp1->amount,
            $user->id
        );

        // Scenario D: Software
        $exp2 = Expense::create([
            'date' => now()->subDays(2)->toDateString(),
            'amount' => 150,
            'category_id' => $catSoftware->id,
            'department_id' => $deptMkt->id,
            'user_id' => $user->id,
            'description' => 'SaaS Bundle',
            'status' => 'approved', // Not paid yet -> Accounts Payable
        ]);
        $this->createAccountingEntry(
            $exp2->date, 
            'Expense Issued: ' . $exp2->description, 
            'Expense', 
            $exp2->id, 
            '5060', // Dr: Software Exp
            '2010', // Cr: Accounts Payable
            $exp2->amount,
            $user->id
        );

        // --- 4. CREATE EMPLOYEE & PAYROLL ---
        // Create user for employee first
        $empUser = User::firstOrCreate(['email' => 'john@example.com'], [
            'name' => 'John Doe',
            'password' => bcrypt('password'),
        ]);

        $emp = Employee::firstOrCreate(['employee_id' => 'EMP-001'], [
            'department_id' => $deptOps->id,
            'hire_date' => now()->subYears(1),
            'status' => 'active',
            'user_id' => $empUser->id,
        ]);
        SalaryStructure::firstOrCreate(['employee_id' => $emp->id], [
            'type' => 'fixed',
            'base_salary' => 6000,
        ]);

        if (Schema::hasTable((new Payroll())->getTable())) {
            $payroll = Payroll::create([
                'employee_id' => $emp->id,
                'period_month' => now()->month,
                'period_year' => now()->year,
                'gross_salary' => 6000,
                'net_salary' => 6000, // Simplifying taxes for demo
                'status' => 'paid',
            ]);
            $this->createAccountingEntry(
                now()->toDateString(),
                'Payroll Run: ' . $emp->employee_id,
                'Payroll',
                $payroll->id,
                '5010', // Dr: Salary Exp
                '1020', // Cr: Bank
                6000,
                $user->id
            );
        }

        // --- 5. CREATE BUDGETS ---
        if (Schema::hasTable((new Budget())->getTable())) {
            $budget = Budget::create([
                'name' => 'Q1 Marketing Push',
                'department_id' => $deptMkt->id,
                'period_month' => now()->month,
                'period_year' => now()->year,
                'total_amount' => 5000,
                'status' => 'approved',
                'user_id' => $user->id,
            ]);
            $marketingAccount = ChartOfAccount::where('code', '5040')->first();
            if ($marketingAccount) {
                BudgetItem::create([
                    'budget_id' => $budget->id,
                    'chart_of_account_id' => $marketingAccount->id,
                    'allocated_amount' => 5000,
                    'notes' => 'Ads and Social Media',
                ]);
            }
        }
    }

    /**
     * Helper to create Journal Entry + Ledger records automatically.
     */
    private function createAccountingEntry($date, $desc, $refType, $refId, $debitCode, $creditCode, $amount, $userId)
    {
        // Find Accounts
        $drAccount = ChartOfAccount::where('code', $debitCode)->first();
        $crAccount = ChartOfAccount::where('code', $creditCode)->first();

        if (!$drAccount || !$crAccount) return;

        // 1. Create Journal Header
        $journal = JournalEntry::create([
            'date' => $date,
            'description' => $desc,
            'entry_number' => 'JE-' . strtoupper(uniqid()),
            'user_id' => $userId,
        ]);

        // 2. Create Journal Items
        JournalEntryItem::create([
            'journal_entry_id' => $journal->id,
            'chart_of_account_id' => $drAccount->id,
            'debit' => $amount,
            'credit' => 0,
        ]);
        JournalEntryItem::create([
            'journal_entry_id' => $journal->id,
            'chart_of_account_id' => $crAccount->id,
            'debit' => 0,
            'credit' => $amount,
        ]);

        // 3. Post to General Ledger
        $this->postToLedger($drAccount, $date, $amount, 0, $refType, $refId);
        $this->postToLedger($crAccount, $date, 0, $amount, $refType, $refId);
    }

    private function postToLedger($account, $date, $debit, $credit, $refType, $refId)
    {
        // Simple balance calculation (in real app, would query distinct sums)
        $currentBalance = $account->balance + ($account->accountType->normal_balance === 'debit' ? ($debit - $credit) : ($credit - $debit));
        
        $account->update(['balance' => $currentBalance]);

        GeneralLedger::create([
            'chart_of_account_id' => $account->id,
            'date' => $date,
            'debit' => $debit,
            'credit' => $credit,
            'balance' => $currentBalance,
            'reference_type' => $refType,
            'reference_id' => $refId,
        ]);
    }
}
