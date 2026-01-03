<?php

namespace App\Providers;

use App\Models\AccountType;
use App\Models\AuditLog;
use App\Models\Backup;
use App\Models\Budget;
use App\Models\ChartOfAccount;
use App\Models\CompanyProfile;
use App\Models\Currency;
use App\Models\DataChangeLog;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Expense;
use App\Models\ExpenseApproval;
use App\Models\ExpenseAttachment;
use App\Models\ExpenseCategory;
use App\Models\FinancialYear;
use App\Models\Income;
use App\Models\IncomeCategory;
use App\Models\IncomeSource;
use App\Models\JournalEntry;
use App\Models\LoginHistory;
use App\Models\Payroll;
use App\Models\SalaryStructure;
use App\Models\SystemSetting;
use App\Models\TaxConfiguration;
use App\Models\User;
use App\Policies\AccountTypePolicy;
use App\Policies\AuditPolicy;
use App\Policies\BackupPolicy;
use App\Policies\BudgetPolicy;
use App\Policies\ChartOfAccountPolicy;
use App\Policies\CompanyProfilePolicy;
use App\Policies\CurrencyPolicy;
use App\Policies\DataChangeLogPolicy;
use App\Policies\DepartmentPolicy;
use App\Policies\EmployeePolicy;
use App\Policies\ExpenseApprovalPolicy;
use App\Policies\ExpenseAttachmentPolicy;
use App\Policies\ExpenseCategoryPolicy;
use App\Policies\ExpensePolicy;
use App\Policies\FinancialYearPolicy;
use App\Policies\IncomeCategoryPolicy;
use App\Policies\IncomePolicy;
use App\Policies\IncomeSourcePolicy;
use App\Policies\JournalEntryPolicy;
use App\Policies\LoginHistoryPolicy;
use App\Policies\PayrollPolicy;
use App\Policies\SalaryStructurePolicy;
use App\Policies\SystemSettingPolicy;
use App\Policies\TaxConfigurationPolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        User::class => UserPolicy::class,
        IncomeCategory::class => IncomeCategoryPolicy::class,
        Income::class => IncomePolicy::class,
        IncomeSource::class => IncomeSourcePolicy::class,
        ExpenseCategory::class => ExpenseCategoryPolicy::class,
        Expense::class => ExpensePolicy::class,
        AccountType::class => AccountTypePolicy::class,
        Budget::class => BudgetPolicy::class,
        ChartOfAccount::class => ChartOfAccountPolicy::class,
        CompanyProfile::class => CompanyProfilePolicy::class,
        Currency::class => CurrencyPolicy::class,
        FinancialYear::class => FinancialYearPolicy::class,
        JournalEntry::class => JournalEntryPolicy::class,
        ExpenseApproval::class => ExpenseApprovalPolicy::class,
        ExpenseAttachment::class => ExpenseAttachmentPolicy::class,
        Department::class => DepartmentPolicy::class,
        Employee::class => EmployeePolicy::class,
        Payroll::class => PayrollPolicy::class,
        SalaryStructure::class => SalaryStructurePolicy::class,
        SystemSetting::class => SystemSettingPolicy::class,
        TaxConfiguration::class => TaxConfigurationPolicy::class,
        AuditLog::class => AuditPolicy::class,
        Backup::class => BackupPolicy::class,
        LoginHistory::class => LoginHistoryPolicy::class,
        DataChangeLog::class => DataChangeLogPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}
