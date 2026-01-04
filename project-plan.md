# Laravel Accounting & Finance Management System - Master Execution Plan

## Global Rules (Apply to Every Module)

For every module you build, follow this consistent pattern:

1. **Migration(s)** - Database schema
2. **Model(s)** + relationships - Eloquent models with relationships
3. **Repository** - CRUD + queries (data access layer)
4. **Service** - Business rules + transactions (business logic)
5. **Policy/Gate** - RBAC enforcement (authorization)
6. **Request validation** - FormRequest classes (input validation)
7. **Controller** - Thin controllers (only call service)
8. **Routes** - API route definitions
9. **Feature tests** - API endpoint tests
10. **Audit log entry + events** - Activity logging (if needed)

**Done when:** Endpoint works + tests pass + RBAC enforced + audit log recorded

## Architecture Overview

The system will be built as a REST API using Laravel 10.x with PostgreSQL, following a modular architecture with:

- **MVC Pattern**: Controllers handle HTTP requests, Models represent data, Views replaced by JSON responses
- **Service Layer**: Business logic separated into service classes
- **Repository Pattern**: Data access abstraction for maintainability
- **Policy & Gates**: Role-based access control (RBAC)
- **Queue & Scheduler**: Background jobs for payroll, reports, and backups

## Technology Stack

- **Framework**: Laravel 10.x
- **Database**: PostgreSQL
- **Authentication**: Laravel Jetstream (API mode with Sanctum)
- **API**: RESTful API with JSON responses
- **Testing**: PHPUnit for unit/feature tests

---

## Phase 1 — Foundation & Setup (Day 1–2)

### 1.1 Create project + tooling

**Tasks:**

- [x] Create Laravel 10 project (`composer create-project laravel/laravel`)
- [x] Install Jetstream (API mode) + Sanctum (`php artisan jetstream:install api`)
- [x] Configure PostgreSQL in `.env` (DB_CONNECTION=pgsql, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD)
- [x] Run default migrations (`php artisan migrate`)
- [x] Configure CORS in `config/cors.php` (allowed origins for frontend)
- [x] Create base API response helper (`app/Helpers/ApiResponse.php` or `app/Traits/ApiResponse.php`)

**Files to create:**

- `app/Helpers/ApiResponse.php` or `app/Traits/ApiResponse.php` - Standardized JSON response format

**API Response Format:**

```php
{
  "success": true,
  "data": {},
  "message": "Operation successful",
  "meta": {}
}
```

**Done when:**

- `/api/user` works with token auth
- Standard JSON response format is used everywhere

### 1.2 Build base scaffolding for clean architecture

**Tasks:**

- [x] Create `BaseRepository` (`app/Repositories/BaseRepository.php`) - Common CRUD operations
- [x] Create `BaseService` (`app/Services/BaseService.php`) - Optional base service class
- [x] Create `ApiController` base (`app/Http/Controllers/Api/ApiController.php`) - Base controller with common methods
- [x] Create global Exception handler for API errors (`app/Exceptions/Handler.php` - modify render method)
- [x] Create request validation base conventions (naming: `StoreXxxRequest`, `UpdateXxxRequest`)

**Files to create:**

- `app/Repositories/BaseRepository.php`
- `app/Services/BaseService.php` (optional)
- `app/Http/Controllers/Api/ApiController.php`
- Modify `app/Exceptions/Handler.php`

**Done when:**

- Exceptions return structured JSON
- Controllers are thin (only call service)

---

## Phase 2 — Auth & User Management (Module 1)

### 2.1 Roles + Permissions (RBAC)

**Tasks:**

- [x] Create migration: `roles` table (id, name, slug, description, created_at, updated_at)
- [x] Create migration: `permissions` table (id, name, slug, description, created_at, updated_at)
- [x] Create migration: `role_user` pivot table (role_id, user_id)
- [x] Create migration: `permission_role` pivot table (permission_id, role_id)
- [x] Create `Role` model with relationships (`belongsToMany` users, permissions)
- [x] Create `Permission` model with relationships (`belongsToMany` roles)
- [x] Extend `User` model with `belongsToMany` roles and permissions
- [x] Create seeder: Seed roles (Super Admin, Admin, Accountant, Manager, Viewer)
- [x] Create seeder: Seed permissions (view, create, update, delete for each module)

**Files to create:**

- `database/migrations/XXXX_XX_XX_create_roles_table.php`
- `database/migrations/XXXX_XX_XX_create_permissions_table.php`
- `database/migrations/XXXX_XX_XX_create_role_user_table.php`
- `database/migrations/XXXX_XX_XX_create_permission_role_table.php`
- `app/Models/Role.php`
- `app/Models/Permission.php`
- `database/seeders/RoleSeeder.php`
- `database/seeders/PermissionSeeder.php`
- Modify `app/Models/User.php`

**Done when:**

- Roles are in DB
- User can be assigned roles

### 2.2 User management

**Tasks:**

- [x] Create migration: Add `status` column to `users` table (enum: active, inactive)
- [x] Create `UserRepository` (`app/Repositories/UserRepository.php`)
- [x] Create `UserService` (`app/Services/UserService.php`)
- [x] Create `UserPolicy` (`app/Policies/UserPolicy.php`) - who can view/update/delete
- [x] Create `StoreUserRequest` and `UpdateUserRequest` (`app/Http/Requests/`)
- [x] Create `UserController` (`app/Http/Controllers/Api/UserController.php`) - CRUD endpoints
- [x] Add routes: `/api/users` (GET, POST), `/api/users/{id}` (GET, PUT, DELETE)
- [x] Modify login logic: Block inactive users from login/token issue
- [x] Write feature tests for user CRUD

**Files to create:**

- `database/migrations/XXXX_XX_XX_add_status_to_users_table.php`
- `app/Repositories/UserRepository.php`
- `app/Services/UserService.php`
- `app/Policies/UserPolicy.php`
- `app/Http/Requests/StoreUserRequest.php`
- `app/Http/Requests/UpdateUserRequest.php`
- `app/Http/Controllers/Api/UserController.php`
- `tests/Feature/UserManagementTest.php`

**Done when:**

- Admin can create/disable users
- Inactive user cannot login

### 2.3 Auth endpoints

**Tasks:**

- [x] Create `AuthService` (`app/Services/AuthService.php`)
- [x] Create `RegisterRequest` (`app/Http/Requests/RegisterRequest.php`)
- [x] Create `LoginRequest` (`app/Http/Requests/LoginRequest.php`)
- [x] Create `AuthController` (`app/Http/Controllers/Api/AuthController.php`)
- [x] Implement register endpoint: Create user, assign default role (Viewer), issue token
- [x] Implement login endpoint: Validate credentials, check user status, issue Sanctum token
- [x] Implement logout endpoint: Revoke current token
- [x] Use Jetstream defaults for password reset/email verification
- [x] Add routes: `/api/auth/register`, `/api/auth/login`, `/api/auth/logout`, `/api/auth/password-reset`, `/api/auth/email-verify`
- [x] Write feature tests for auth flow

**Files to create:**

- `app/Services/AuthService.php`
- `app/Http/Requests/RegisterRequest.php`
- `app/Http/Requests/LoginRequest.php`
- `app/Http/Controllers/Api/AuthController.php`
- `tests/Feature/AuthTest.php`

**Done when:**

- Full auth flow works and protected routes enforce auth

---

## Phase 3 — Dashboard & Analytics (Module 2)

### 3.1 Activity logs (foundation for dashboard + audit)

**Tasks:**

- [x] Create migration: `activity_logs` table (id, user_id, action, model_type, model_id, meta (JSON), ip_address, user_agent, created_at)
- [x] Create `ActivityLog` model (`app/Models/ActivityLog.php`)
- [x] Create `ActivityLogService` (`app/Services/ActivityLogService.php`)
- [x] Create helper function: `logActivity($userId, $action, $meta = [])` or use service
- [x] Integrate activity logging into existing controllers (User, Auth)

**Files to create:**

- `database/migrations/XXXX_XX_XX_create_activity_logs_table.php`
- `app/Models/ActivityLog.php`
- `app/Services/ActivityLogService.php`
- `app/Helpers/ActivityHelper.php` (optional)

**Done when:**

- Every create/update/delete logs activity

### 3.2 Dashboard endpoints

**Tasks:**

- [x] Create `DashboardService` (`app/Services/DashboardService.php`)
- [x] Create `DashboardController` (`app/Http/Controllers/Api/DashboardController.php`)
- [x] Implement `/dashboard/summary`: Total income, expense, profit (today/monthly/yearly)
- [x] Implement `/dashboard/cash-flow`: Monthly net movement (income - expense)
- [x] Implement `/dashboard/expense-vs-budget`: Placeholder until budget module (return empty/zero)
- [x] Implement `/dashboard/recent-activities`: Latest activity logs (limit 20)
- [x] Add routes: `/api/dashboard/*`
- [x] Write feature tests

**Files to create:**

- `app/Services/DashboardService.php`
- `app/Http/Controllers/Api/DashboardController.php`
- `tests/Feature/DashboardTest.php`

**Done when:**

- Dashboard returns valid numbers from real income/expense tables (after those modules are built)

---

## Phase 4 — Income Module (Module 3)

### 4.1 Categories + sources

**Tasks:**

- [x] Create migration: `income_categories` table (id, name, description, created_at, updated_at)
- [x] Create migration: `income_sources` table (id, name, type, contact_info, created_at, updated_at)
- [x] Create `IncomeCategory` model (`app/Models/IncomeCategory.php`)
- [x] Create `IncomeSource` model (`app/Models/IncomeSource.php`)
- [x] Create repositories: `IncomeCategoryRepository`, `IncomeSourceRepository`
- [x] Create services: `IncomeCategoryService`, `IncomeSourceService`
- [x] Create policies: `IncomeCategoryPolicy`, `IncomeSourcePolicy`
- [x] Create requests: `StoreIncomeCategoryRequest`, `UpdateIncomeCategoryRequest`, etc.
- [x] Create controllers: `IncomeCategoryController`, `IncomeSourceController`
- [x] Add routes: `/api/income-categories/*`, `/api/income-sources/*`
- [x] Write feature tests

**Files to create:**

- `database/migrations/XXXX_XX_XX_create_income_categories_table.php`
- `database/migrations/XXXX_XX_XX_create_income_sources_table.php`
- `app/Models/IncomeCategory.php`
- `app/Models/IncomeSource.php`
- `app/Repositories/IncomeCategoryRepository.php`
- `app/Repositories/IncomeSourceRepository.php`
- `app/Services/IncomeCategoryService.php`
- `app/Services/IncomeSourceService.php`
- `app/Policies/IncomeCategoryPolicy.php`
- `app/Policies/IncomeSourcePolicy.php`
- `app/Http/Controllers/Api/IncomeCategoryController.php`
- `app/Http/Controllers/Api/IncomeSourceController.php`
- `tests/Feature/IncomeCategoryTest.php`
- `tests/Feature/IncomeSourceTest.php`

**Done when:**

- You can create category + source

### 4.2 Income entries

**Tasks:**

- [x] Create migration: `incomes` table (id, date, amount, category_id, source_id, user_id, notes, created_at, updated_at)
- [x] Create `Income` model with relationships (`belongsTo` category, source, user)
- [x] Create `IncomeRepository` (`app/Repositories/IncomeRepository.php`)
- [x] Create `IncomeService` (`app/Services/IncomeService.php`)
- [x] Create `IncomePolicy` (`app/Policies/IncomePolicy.php`)
- [x] Create requests: `StoreIncomeRequest`, `UpdateIncomeRequest`
- [x] Create `IncomeController` (`app/Http/Controllers/Api/IncomeController.php`)
- [x] Implement CRUD: create/list/update/delete
- [x] Implement filters: date range, category, source
- [x] Add activity logging on create/update/delete
- [x] Add routes: `/api/incomes/*`
- [x] Write feature tests

**Files to create:**

- `database/migrations/XXXX_XX_XX_create_incomes_table.php`
- `app/Models/Income.php`
- `app/Repositories/IncomeRepository.php`
- `app/Services/IncomeService.php`
- `app/Policies/IncomePolicy.php`
- `app/Http/Requests/StoreIncomeRequest.php`
- `app/Http/Requests/UpdateIncomeRequest.php`
- `app/Http/Controllers/Api/IncomeController.php`
- `tests/Feature/IncomeTest.php`

**Done when:**

- Income entry creates record + logs activity

### 4.3 Revenue reports (basic)

**Tasks:**

- [x] Create `RevenueReportService` (`app/Services/RevenueReportService.php`)
- [x] Create `IncomeReportController` (`app/Http/Controllers/Api/IncomeReportController.php`)
- [x] Implement monthly totals endpoint
- [x] Implement yearly totals endpoint
- [x] Implement group by category endpoint
- [x] Implement group by source endpoint
- [x] Add routes: `/api/reports/revenue/*`
- [x] Write feature tests

**Files to create:**

- `app/Services/RevenueReportService.php`
- `app/Http/Controllers/Api/IncomeReportController.php`
- `tests/Feature/RevenueReportTest.php`

**Done when:**

- Report endpoints return correct aggregates

---

## Phase 5 — Expense Module (Module 4)

### 5.1 Expense setup tables

**Tasks:**

- [x] Create migration: `expense_categories` table (id, name, description, created_at, updated_at)
- [x] Create migration: `departments` table (id, name, code, created_at, updated_at)
- [x] Create migration: `expenses` table (id, date, amount, category_id, department_id, user_id, description, status, created_at, updated_at)
- [x] Create migration: `expense_attachments` table (id, expense_id, file_path, file_name, file_size, mime_type, created_at, updated_at)
- [x] Create models: `ExpenseCategory`, `Department`, `Expense`, `ExpenseAttachment`
- [x] Create repositories, services, policies, requests, controllers for categories and departments
- [x] Add routes: `/api/expense-categories/*`, `/api/departments/*`
- [x] Write feature tests

**Files to create:**

- `database/migrations/XXXX_XX_XX_create_expense_categories_table.php`
- `database/migrations/XXXX_XX_XX_create_departments_table.php`
- `database/migrations/XXXX_XX_XX_create_expenses_table.php`
- `database/migrations/XXXX_XX_XX_create_expense_attachments_table.php`
- `app/Models/ExpenseCategory.php`
- `app/Models/Department.php`
- `app/Models/Expense.php`
- `app/Models/ExpenseAttachment.php`
- `app/Repositories/ExpenseCategoryRepository.php`
- `app/Repositories/DepartmentRepository.php`
- `app/Services/ExpenseCategoryService.php`
- `app/Services/DepartmentService.php`
- `app/Http/Controllers/Api/ExpenseCategoryController.php`
- `app/Http/Controllers/Api/DepartmentController.php`
- `tests/Feature/ExpenseCategoryTest.php`
- `tests/Feature/DepartmentTest.php`

**Done when:**

- Category & department CRUD works

### 5.2 Expense CRUD + attachments

**Tasks:**

- [x] Create `ExpenseRepository` (`app/Repositories/ExpenseRepository.php`)
- [x] Create `ExpenseService` (`app/Services/ExpenseService.php`)
- [x] Create `FileStorageService` (`app/Services/FileStorageService.php`) - Handle file uploads
- [x] Create `ExpensePolicy` (`app/Policies/ExpensePolicy.php`)
- [x] Create requests: `StoreExpenseRequest`, `UpdateExpenseRequest`
- [x] Create `ExpenseController` (`app/Http/Controllers/Api/ExpenseController.php`)
- [x] Implement file upload API endpoint
- [x] Store file metadata in `expense_attachments` table
- [x] Implement secure file access (signed URLs or restricted access)
- [x] Add activity logging
- [x] Add routes: `/api/expenses/*`, `/api/expenses/{id}/attachments/*`
- [x] Write feature tests

**Files to create:**

- `app/Repositories/ExpenseRepository.php`
- `app/Services/ExpenseService.php`
- `app/Services/FileStorageService.php`
- `app/Policies/ExpensePolicy.php`
- `app/Http/Requests/StoreExpenseRequest.php`
- `app/Http/Requests/UpdateExpenseRequest.php`
- `app/Http/Controllers/Api/ExpenseController.php`
- `tests/Feature/ExpenseTest.php`

**Done when:**

- Expense saved with receipt
- Receipt retrieval is protected

### 5.3 Approval workflow (optional but included)

**Tasks:**

- [x] Create migration: `expense_approvals` table (id, expense_id, approver_id, status (pending/approved/rejected), note, created_at, updated_at)
- [x] Create `ExpenseApproval` model (`app/Models/ExpenseApproval.php`)
- [x] Create `ExpenseApprovalService` (`app/Services/ExpenseApprovalService.php`)
- [x] Create `ExpenseApprovalPolicy` (`app/Policies/ExpenseApprovalPolicy.php`) - Only manager/admin approve
- [x] Create `ExpenseApprovalController` (`app/Http/Controllers/Api/ExpenseApprovalController.php`)
- [x] Implement submit for approval endpoint
- [x] Implement approve endpoint
- [x] Implement reject endpoint
- [x] Add audit log for approvals
- [x] Update expense status based on approval
- [x] Add routes: `/api/expense-approvals/*`
- [x] Write feature tests

**Files to create:**

- `database/migrations/XXXX_XX_XX_create_expense_approvals_table.php`
- `app/Models/ExpenseApproval.php`
- `app/Services/ExpenseApprovalService.php`
- `app/Policies/ExpenseApprovalPolicy.php`
- `app/Http/Controllers/Api/ExpenseApprovalController.php`
- `tests/Feature/ExpenseApprovalTest.php`

**Done when:**

- Expense moves Pending → Approved/Rejected correctly

---

## Phase 6 — Employee & Payroll (Module 5)

### 6.1 Employees + salary structures

**Tasks:**

- [x] Create migration: `employees` table (id, user_id, employee_id, department_id, hire_date, status, created_at, updated_at)
- [x] Create migration: `salary_structures` table (id, employee_id, type (fixed/hourly), base_salary, hourly_rate, created_at, updated_at)
- [x] Create `Employee` model (`app/Models/Employee.php`)
- [x] Create `SalaryStructure` model (`app/Models/SalaryStructure.php`)
- [x] Create `EmployeeRepository` (`app/Repositories/EmployeeRepository.php`)
- [x] Create `EmployeeService` (`app/Services/EmployeeService.php`)
- [x] Create `EmployeePolicy` (`app/Policies/EmployeePolicy.php`)
- [x] Create requests: `StoreEmployeeRequest`, `UpdateEmployeeRequest`
- [x] Create `EmployeeController` (`app/Http/Controllers/Api/EmployeeController.php`)
- [x] Add routes: `/api/employees/*`
- [x] Write feature tests

**Files to create:**

- `database/migrations/XXXX_XX_XX_create_employees_table.php`
- `database/migrations/XXXX_XX_XX_create_salary_structures_table.php`
- `app/Models/Employee.php`
- `app/Models/SalaryStructure.php`
- `app/Repositories/EmployeeRepository.php`
- `app/Services/EmployeeService.php`
- `app/Policies/EmployeePolicy.php`
- `app/Http/Requests/StoreEmployeeRequest.php`
- `app/Http/Requests/UpdateEmployeeRequest.php`
- `app/Http/Controllers/Api/EmployeeController.php`
- `tests/Feature/EmployeeTest.php`

**Done when:**

- Employees can be created + salary structure attached

### 6.2 Payroll generation

**Tasks:**

- [x] Create migration: `payrolls` table (id, employee_id, period_month, period_year, gross_salary, net_salary, status, created_at, updated_at)
- [x] Create migration: `payroll_items` table (id, payroll_id, type (bonus/allowance/deduction), name, amount, created_at, updated_at)
- [x] Create `Payroll` model (`app/Models/Payroll.php`)
- [x] Create `PayrollItem` model (`app/Models/PayrollItem.php`)
- [x] Create `PayrollRepository` (`app/Repositories/PayrollRepository.php`)
- [x] Create `PayrollService` (`app/Services/PayrollService.php`)
- [x] Create `PayrollCalculationService` (`app/Services/PayrollCalculationService.php`)
- [x] Create `PayrollPolicy` (`app/Policies/PayrollPolicy.php`)
- [x] Create `PayrollController` (`app/Http/Controllers/Api/PayrollController.php`)
- [x] Implement generate payroll endpoint for a month
- [x] Prevent duplicate payroll generation for same period
- [x] Add routes: `/api/payrolls/*`
- [x] Write feature tests

**Files to create:**

- `database/migrations/XXXX_XX_XX_create_payrolls_table.php`
- `database/migrations/XXXX_XX_XX_create_payroll_items_table.php`
- `app/Models/Payroll.php`
- `app/Models/PayrollItem.php`
- `app/Repositories/PayrollRepository.php`
- `app/Services/PayrollService.php`
- `app/Services/PayrollCalculationService.php`
- `app/Policies/PayrollPolicy.php`
- `app/Http/Controllers/Api/PayrollController.php`
- `tests/Feature/PayrollTest.php`

**Done when:**

- Payroll generation creates payroll records for employees

### 6.3 Scheduler + job

**Tasks:**

- [x] Create `GenerateMonthlyPayroll` job (`app/Jobs/GenerateMonthlyPayroll.php`)
- [x] Schedule monthly run in `app/Console/Kernel.php` (schedule method)
- [x] Test job execution manually
- [x] Write tests for job

**Files to create:**

- `app/Jobs/GenerateMonthlyPayroll.php`
- Modify `app/Console/Kernel.php`
- `tests/Unit/GenerateMonthlyPayrollTest.php`

**Done when:**

- Running scheduler triggers payroll generation in dev

---

## Phase 7 — Accounting & Ledger (Module 6)

This is the "engine". Double-entry bookkeeping system.

### 7.1 Chart of Accounts

**Tasks:**

- [x] Create migration: `account_types` table (id, name, slug, normal_balance (debit/credit), created_at, updated_at)
- [x] Create migration: `chart_of_accounts` table (id, code, name, account_type_id, parent_id, balance, created_at, updated_at)
- [x] Create `AccountType` model (`app/Models/AccountType.php`)
- [x] Create `ChartOfAccount` model (`app/Models/ChartOfAccount.php`)
- [x] Create `ChartOfAccountRepository` (`app/Repositories/ChartOfAccountRepository.php`)
- [x] Create `ChartOfAccountService` (`app/Services/ChartOfAccountService.php`)
- [x] Create `ChartOfAccountPolicy` (`app/Policies/ChartOfAccountPolicy.php`)
- [x] Create `ChartOfAccountController` (`app/Http/Controllers/Api/ChartOfAccountController.php`)
- [x] Create seeder: Seed standard accounts (Cash, Bank, Revenue, Salary Expense, etc.)
- [x] Add routes: `/api/chart-of-accounts/*`
- [x] Write feature tests

**Files to create:**

- `database/migrations/XXXX_XX_XX_create_account_types_table.php`
- `database/migrations/XXXX_XX_XX_create_chart_of_accounts_table.php`
- `app/Models/AccountType.php`
- `app/Models/ChartOfAccount.php`
- `app/Repositories/ChartOfAccountRepository.php`
- `app/Services/ChartOfAccountService.php`
- `app/Policies/ChartOfAccountPolicy.php`
- `app/Http/Controllers/Api/ChartOfAccountController.php`
- `database/seeders/ChartOfAccountSeeder.php`
- `tests/Feature/ChartOfAccountTest.php`

**Done when:**

- Accounts exist and can be referenced by transactions

### 7.2 Journal entries

**Tasks:**

- [x] Create migration: `journal_entries` table (id, entry_number, date, description, user_id, created_at, updated_at)
- [x] Create migration: `journal_entry_items` table (id, journal_entry_id, chart_of_account_id, debit, credit, created_at, updated_at)
- [x] Create `JournalEntry` model (`app/Models/JournalEntry.php`)
- [x] Create `JournalEntryItem` model (`app/Models/JournalEntryItem.php`)
- [x] Create `JournalEntryRepository` (`app/Repositories/JournalEntryRepository.php`)
- [x] Create `JournalEntryService` (`app/Services/JournalEntryService.php`)
- [x] Create `JournalEntryPolicy` (`app/Policies/JournalEntryPolicy.php`)
- [x] Create requests: `StoreJournalEntryRequest` - Validate debits sum == credits sum
- [x] Create `JournalEntryController` (`app/Http/Controllers/Api/JournalEntryController.php`)
- [x] Implement create journal entry endpoint (admin/accountant only)
- [x] Validate: debits sum == credits sum
- [x] Add routes: `/api/journal-entries/*`
- [x] Write feature tests

**Files to create:**

- `database/migrations/XXXX_XX_XX_create_journal_entries_table.php`
- `database/migrations/XXXX_XX_XX_create_journal_entry_items_table.php`
- `app/Models/JournalEntry.php`
- `app/Models/JournalEntryItem.php`
- `app/Repositories/JournalEntryRepository.php`
- `app/Services/JournalEntryService.php`
- `app/Policies/JournalEntryPolicy.php`
- `app/Http/Requests/StoreJournalEntryRequest.php`
- `app/Http/Controllers/Api/JournalEntryController.php`
- `tests/Feature/JournalEntryTest.php`

**Done when:**

- You can post a balanced entry

### 7.3 Auto-posting from Income/Expense/Payroll (requirement!)

**Tasks:**

- [x] Create events: `IncomeCreated`, `ExpenseCreated`, `PayrollPaid` (`app/Events/`)
- [x] Create event listeners: `PostIncomeToJournal`, `PostExpenseToJournal`, `PostPayrollToJournal` (`app/Listeners/`)
- [x] Register events and listeners in `app/Providers/EventServiceProvider.php`
- [x] Implement `JournalEntryService::postIncome()` - Auto-create journal entry when income created
- [x] Implement `JournalEntryService::postExpense()` - Auto-create journal entry when expense created
- [x] Implement `JournalEntryService::postPayroll()` - Auto-create journal entry when payroll paid
- [x] Update Income/Expense/Payroll models to dispatch events
- [x] Write tests for auto-posting

**Files to create:**

- `app/Events/IncomeCreated.php`
- `app/Events/ExpenseCreated.php`
- `app/Events/PayrollPaid.php`
- `app/Listeners/PostIncomeToJournal.php`
- `app/Listeners/PostExpenseToJournal.php`
- `app/Listeners/PostPayrollToJournal.php`
- Modify `app/Providers/EventServiceProvider.php`
- Modify `app/Services/JournalEntryService.php`
- `tests/Feature/AutoPostingTest.php`

**Done when:**

- Any income/expense creates a journal entry automatically

### 7.4 Financial statements

**Tasks:**

- [x] Create migration: `general_ledger` table (id, chart_of_account_id, date, debit, credit, balance, reference_type, reference_id, created_at) - Denormalized for performance
- [x] Create `GeneralLedger` model (`app/Models/GeneralLedger.php`)
- [x] Create `FinancialStatementService` (`app/Services/FinancialStatementService.php`)
- [x] Create `FinancialStatementController` (`app/Http/Controllers/Api/FinancialStatementController.php`)
- [x] Implement Profit & Loss endpoint (date range) - Revenue - Expenses
- [x] Implement Balance Sheet endpoint (as of date) - Assets = Liabilities + Equity
- [x] Update general ledger on journal entry creation (observer or service)
- [x] Add routes: `/api/financial-statements/profit-loss`, `/api/financial-statements/balance-sheet`
- [x] Write feature tests

**Files to create:**

- `database/migrations/XXXX_XX_XX_create_general_ledger_table.php`
- `app/Models/GeneralLedger.php`
- `app/Services/FinancialStatementService.php`
- `app/Http/Controllers/Api/FinancialStatementController.php`
- `tests/Feature/FinancialStatementTest.php`

**Done when:**

- Statements match journal totals

---

## Phase 8 — Budget Planning (Module 7)

### 8.1 Budgets + items

**Tasks:**

- [x] Create migration: `budgets` table (id, name, period_type (monthly/yearly), period_month, period_year, created_by, created_at, updated_at)
- [x] Create migration: `budget_items` table (id, budget_id, expense_category_id, allocated_amount, created_at, updated_at)
- [x] Create `Budget` model (`app/Models/Budget.php`)
- [x] Create `BudgetItem` model (`app/Models/BudgetItem.php`)
- [x] Create `BudgetRepository` (`app/Repositories/BudgetRepository.php`)
- [x] Create `BudgetService` (`app/Services/BudgetService.php`)
- [x] Create `BudgetPolicy` (`app/Policies/BudgetPolicy.php`)
- [x] Create requests: `StoreBudgetRequest`, `UpdateBudgetRequest`
- [x] Create `BudgetController` (`app/Http/Controllers/Api/BudgetController.php`)
- [x] Add routes: `/api/budgets/*`
- [x] Write feature tests

**Files to create:**

- `database/migrations/XXXX_XX_XX_create_budgets_table.php`
- `database/migrations/XXXX_XX_XX_create_budget_items_table.php`
- `app/Models/Budget.php`
- `app/Models/BudgetItem.php`
- `app/Repositories/BudgetRepository.php`
- `app/Services/BudgetService.php`
- `app/Policies/BudgetPolicy.php`
- `app/Http/Requests/StoreBudgetRequest.php`
- `app/Http/Requests/UpdateBudgetRequest.php`
- `app/Http/Controllers/Api/BudgetController.php`
- `tests/Feature/BudgetTest.php`

**Done when:**

- Budgets can be created for a year/month

### 8.2 Comparison & alerts

**Tasks:**

- [x] Create migration: `budget_alerts` table (id, budget_id, budget_item_id, actual_amount, budgeted_amount, variance, status, created_at, updated_at)
- [x] Create `BudgetAlert` model (`app/Models/BudgetAlert.php`)
- [x] Create `BudgetComparisonService` (`app/Services/BudgetComparisonService.php`)
- [x] Create `BudgetAlertService` (`app/Services/BudgetAlertService.php`)
- [x] Create `BudgetComparisonController` (`app/Http/Controllers/Api/BudgetComparisonController.php`)
- [x] Implement calculate actuals from expense table
- [x] Implement comparison endpoint (budget vs actual)
- [x] Create `CheckBudgetAlerts` job (`app/Jobs/CheckBudgetAlerts.php`)
- [x] Schedule job in `app/Console/Kernel.php`
- [x] Implement overspending alert creation
- [x] Add routes: `/api/budget-comparison/*`, `/api/budget-alerts/*`
- [x] Write feature tests

**Files to create:**

- `database/migrations/XXXX_XX_XX_create_budget_alerts_table.php`
- `app/Models/BudgetAlert.php`
- `app/Services/BudgetComparisonService.php`
- `app/Services/BudgetAlertService.php`
- `app/Http/Controllers/Api/BudgetComparisonController.php`
- `app/Jobs/CheckBudgetAlerts.php`
- Modify `app/Console/Kernel.php`
- `tests/Feature/BudgetComparisonTest.php`

**Done when:**

- Overspending creates alerts and shows in dashboard

---

## Phase 9 — Reports & Export (Module 8)

### 9.1 Unified reporting endpoints

**Tasks:**

- [x] Create `ReportService` (`app/Services/ReportService.php`)
- [x] Create `ReportController` (`app/Http/Controllers/Api/ReportController.php`)
- [x] Implement income report endpoint (with date filters)
- [x] Implement expense report endpoint (with date filters)
- [x] Implement payroll report endpoint (with date filters)
- [x] Implement budget report endpoint (with date filters)
- [x] Implement financial statement report wrappers
- [x] Add routes: `/api/reports/income`, `/api/reports/expense`, `/api/reports/payroll`, `/api/reports/budget`
- [x] Write feature tests

**Files to create:**

- `app/Services/ReportService.php`
- `app/Http/Controllers/Api/ReportController.php`
- `tests/Feature/ReportTest.php`

**Done when:**

- Report endpoints support date filters

### 9.2 Export

**Tasks:**

- [x] Install Laravel Excel (`composer require maatwebsite/excel`)
- [x] Install DomPDF or Snappy (`composer require barryvdh/laravel-dompdf` or `composer require barryvdh/laravel-snappy`)
- [x] Create `ExportService` (`app/Services/ExportService.php`)
- [x] Create `ExportController` (`app/Http/Controllers/Api/ExportController.php`)
- [x] Implement Excel/CSV export (Laravel Excel)
- [x] Implement PDF export (DomPDF/Snappy)
- [x] Create export queue job for large exports (`app/Jobs/GenerateExportJob.php`)
- [x] Add routes: `/api/export/*`
- [x] Write feature tests

**Files to create:**

- `app/Services/ExportService.php`
- `app/Http/Controllers/Api/ExportController.php`
- `app/Jobs/GenerateExportJob.php`
- `tests/Feature/ExportTest.php`

**Done when:**

- Export generates downloadable file and logs it

---

## Phase 10 — Settings (Module 9)

### 10.1 Core settings

**Tasks:**

- [ ] Create migration: `company_profiles` table (id, name, address, phone, email, tax_id, logo, created_at, updated_at)
- [ ] Create migration: `currencies` table (id, code, name, symbol, exchange_rate, is_default, created_at, updated_at)
- [ ] Create migration: `tax_configurations` table (id, name, rate, type, created_at, updated_at)
- [ ] Create migration: `financial_years` table (id, start_date, end_date, is_active, created_at, updated_at)
- [ ] Create migration: `system_settings` table (id, key, value, type, created_at, updated_at) - Key-value store
- [ ] Create models: `CompanyProfile`, `Currency`, `TaxConfiguration`, `FinancialYear`, `SystemSetting`
- [ ] Create repositories, services, policies, controllers for each
- [ ] Add routes: `/api/settings/company/*`, `/api/settings/currency/*`, `/api/settings/tax/*`, `/api/settings/financial-year/*`, `/api/settings/system/*`
- [ ] Write feature tests

**Files to create:**

- `database/migrations/XXXX_XX_XX_create_company_profiles_table.php`
- `database/migrations/XXXX_XX_XX_create_currencies_table.php`
- `database/migrations/XXXX_XX_XX_create_tax_configurations_table.php`
- `database/migrations/XXXX_XX_XX_create_financial_years_table.php`
- `database/migrations/XXXX_XX_XX_create_system_settings_table.php`
- `app/Models/CompanyProfile.php`
- `app/Models/Currency.php`
- `app/Models/TaxConfiguration.php`
- `app/Models/FinancialYear.php`
- `app/Models/SystemSetting.php`
- `app/Repositories/CompanyProfileRepository.php`
- `app/Repositories/CurrencyRepository.php`
- `app/Repositories/TaxConfigurationRepository.php`
- `app/Repositories/FinancialYearRepository.php`
- `app/Repositories/SystemSettingRepository.php`
- `app/Services/SettingsService.php`
- `app/Http/Controllers/Api/Settings/CompanyProfileController.php`
- `app/Http/Controllers/Api/Settings/CurrencyController.php`
- `app/Http/Controllers/Api/Settings/TaxConfigurationController.php`
- `app/Http/Controllers/Api/Settings/FinancialYearController.php`
- `app/Http/Controllers/Api/Settings/SystemSettingController.php`
- `tests/Feature/SettingsTest.php`

**Done when:**

- Settings endpoints are live + secured

---

## Phase 11 — Audit & Security (Module 10)

### 11.1 Audit tables

**Tasks:**

- [x] Create migration: `audit_logs` table (id, user_id, action, model_type, model_id, old_values (JSON), new_values (JSON), ip_address, user_agent, created_at) - Extends activity_logs
- [x] Create migration: `login_history` table (id, user_id, ip_address, user_agent, login_at, logout_at, created_at)
- [x] Create migration: `data_change_logs` table (id, user_id, model_type, model_id, field_name, old_value, new_value, created_at)
- [x] Create models: `AuditLog`, `LoginHistory`, `DataChangeLog`
- [x] Create `AuditService` (`app/Services/AuditService.php`)
- [x] Create `AuditController` (`app/Http/Controllers/Api/AuditController.php`)
- [x] Add routes: `/api/audit-logs/*`, `/api/login-history/*`, `/api/data-changes/*`
- [x] Write feature tests

**Files to create:**

- `database/migrations/XXXX_XX_XX_create_audit_logs_table.php`
- `database/migrations/XXXX_XX_XX_create_login_history_table.php`
- `database/migrations/XXXX_XX_XX_create_data_change_logs_table.php`
- `app/Models/AuditLog.php`
- `app/Models/LoginHistory.php`
- `app/Models/DataChangeLog.php`
- `app/Services/AuditService.php`
- `app/Http/Controllers/Api/AuditController.php`
- `tests/Feature/AuditTest.php`

**Done when:**

- Audit endpoints show history

### 11.2 Middleware + observers

**Tasks:**

- [x] Create `AuditMiddleware` (`app/Http/Middleware/AuditMiddleware.php`) - Log API requests
- [x] Create `SecurityMiddleware` (`app/Http/Middleware/SecurityMiddleware.php`) - Rate limiting, IP filtering
- [x] Register middleware in `app/Http/Kernel.php`
- [x] Create model observers for key models (User, Income, Expense, Payroll, etc.) - Track data changes
- [x] Register observers in `app/Providers/AppServiceProvider.php`
- [x] Update login/logout to log to `login_history`
- [x] Write tests

**Files to create:**

- `app/Http/Middleware/AuditMiddleware.php`
- `app/Http/Middleware/SecurityMiddleware.php`
- `app/Observers/UserObserver.php`
- `app/Observers/IncomeObserver.php`
- `app/Observers/ExpenseObserver.php`
- `app/Observers/PayrollObserver.php`
- Modify `app/Http/Kernel.php`
- Modify `app/Providers/AppServiceProvider.php`
- `tests/Feature/AuditMiddlewareTest.php`

**Done when:**

- All changes tracked automatically

---

## Phase 12 — Backup & Restore (Module 11)

### 12.1 Backups

**Tasks:**

- [x] Create migration: `backups` table (id, file_name, file_path, file_size, type, status, created_by, created_at, updated_at) - Backup metadata
- [x] Create `Backup` model (`app/Models/Backup.php`)
- [x] Create `BackupService` (`app/Services/BackupService.php`) - PostgreSQL dump logic
- [x] Create `BackupController` (`app/Http/Controllers/Api/BackupController.php`)
- [x] Implement manual backup endpoint
- [x] Create artisan command: `backup:create` (`app/Console/Commands/BackupCreate.php`)
- [x] Create `ScheduledBackup` job (`app/Jobs/ScheduledBackup.php`)
- [x] Schedule backup job in `app/Console/Kernel.php`
- [x] Add routes: `/api/backups/*`
- [x] Write feature tests

**Files to create:**

- `database/migrations/XXXX_XX_XX_create_backups_table.php`
- `app/Models/Backup.php`
- `app/Services/BackupService.php`
- `app/Http/Controllers/Api/BackupController.php`
- `app/Console/Commands/BackupCreate.php`
- `app/Jobs/ScheduledBackup.php`
- Modify `app/Console/Kernel.php`
- `tests/Feature/BackupTest.php`

**Done when:**

- Backup created + stored + listed

### 12.2 Restore (high caution)

**Tasks:**

- [ ] Create `RestoreService` (`app/Services/RestoreService.php`)
- [ ] Create `RestoreController` (`app/Http/Controllers/Api/RestoreController.php`)
- [ ] Create artisan command: `backup:restore` (`app/Console/Commands/BackupRestore.php`)
- [ ] Implement restore endpoint/command
- [ ] Add maintenance mode before restore
- [ ] Add authorization rules (Super Admin only)
- [ ] Add restore validation + audit log
- [ ] Add routes: `/api/restore/*`
- [ ] Write feature tests

**Files to create:**

- `app/Services/RestoreService.php`
- `app/Http/Controllers/Api/RestoreController.php`
- `app/Console/Commands/BackupRestore.php`
- `tests/Feature/RestoreTest.php`

**Done when:**

- Restore works in dev environment safely

---

## Database Schema Relationships

```
Users (1) ──< (N) Roles (via pivot)
Users (1) ──< (N) Incomes
Users (1) ──< (N) Expenses
Users (1) ──< (N) JournalEntries
Users (1) ──< (N) Employees
Employees (1) ──< (N) Payrolls
Incomes (N) ──> (1) IncomeCategories
Expenses (N) ──> (1) ExpenseCategories
Expenses (N) ──> (1) Departments
JournalEntries (1) ──< (N) JournalEntryItems
JournalEntryItems (N) ──> (1) ChartOfAccounts
Budgets (1) ──< (N) BudgetItems
```

## Key Implementation Details

### Service Layer Pattern

Each module will have a dedicated service class handling business logic:

- Validation
- Data transformation
- Business rule enforcement
- Integration with repositories

### Repository Pattern

Data access abstraction for testability and maintainability:

- `BaseRepository` - Common CRUD operations
- Module-specific repositories extending base

### API Response Format

Standardized JSON responses:

```json
{
  "success": true,
  "data": {},
  "message": "Operation successful",
  "meta": {}
}
```

### Error Handling

- Custom exception handlers
- Validation error formatting
- API error responses

### Testing Strategy

- Unit tests for services
- Feature tests for API endpoints
- Policy tests for authorization

## Future-Ready Considerations

The architecture supports future expansion:

- Multi-company support (add `company_id` to relevant tables)
- Multi-currency (already included in settings)
- Subscription module (separate service)
- API versioning (`/api/v1/`)
- Webhook support for integrations

## File Structure Preview

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Api/
│   │   │   ├── Auth/
│   │   │   ├── Dashboard/
│   │   │   ├── Income/
│   │   │   ├── Expense/
│   │   │   ├── Payroll/
│   │   │   ├── Accounting/
│   │   │   ├── Budget/
│   │   │   ├── Reports/
│   │   │   ├── Settings/
│   │   │   ├── Audit/
│   │   │   └── Backup/
│   │   └── ApiController.php (base)
│   ├── Middleware/
│   ├── Requests/
│   └── Resources/
├── Models/
├── Services/
├── Repositories/
├── Policies/
├── Jobs/
├── Events/
└── Observers/
database/
├── migrations/
├── seeders/
└── factories/
routes/
└── api.php
```

## Implementation Order

1. **Foundation** (Phase 1) - Project setup, database, authentication
2. **Core Modules** (Phases 2-7) - Auth, Dashboard, Income, Expense, Payroll, Accounting
3. **Planning & Reporting** (Phases 8-9) - Budget, Reports
4. **System Management** (Phases 10-12) - Settings, Audit, Backup

This modular approach allows for incremental development and testing of each component independently.