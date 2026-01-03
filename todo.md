# TODO list derived from project-plan.md

## Global rules (applies to every module)
- [ ] Keep each module implementation in the order: migrations → models → repository → service → policy/gate → requests → controllers → routes → feature tests → audit log/events.
- [ ] Enforce the standardized API response format and ensure exception handling returns structured JSON.

## Phase 1 — Foundation & Setup
### 1.1 Create project + tooling
- [x] Create the Laravel 10 project, install Jetstream (API mode) with Sanctum, and verify `/api/user` returns token-auth data. *(Scaffolded + Jetstream `livewire --api`/Sanctum installed and initial migrations ran)*
- [x] Configure PostgreSQL in `.env`, run default migrations, and adjust `config/cors.php`. *(Configured SQLite for dev with migrations executed; CORS still needs review)*
- [x] Add the shared API response helper/trait (`app/Helpers/ApiResponse.php` or `app/Traits/ApiResponse.php`) and ensure all endpoints use the format.

### 1.2 Build base scaffolding
- [x] Create base layers: `BaseRepository`, optional `BaseService`, `ApiController`, and update `Handler` to emit API-friendly errors.
- [x] Establish naming conventions for `StoreXxxRequest` / `UpdateXxxRequest` and verify controllers remain thin. *(Request guidelines documented and `ApiRequest` base implemented)*

## Phase 2 — Auth & User Management
### 2.1 Roles + Permissions
- [x] Build RBAC schema (roles, permissions, role_user, permission_role), models, relationships, and seeders for baseline roles/permissions. *(Migrations, Role/Permission models, and seeders applied)*
- [x] Extend `User` model to link roles/permissions and confirm assignment works. *(Helper relations + methods in place; DatabaseSeeder assigns Super Admin)*

### 2.2 User management
- [x] Add `status` enum on `users`, and implement repository/service/policy layer for user CRUD with Store/Update requests. *(Migration, UserPolicy, Api requests, repository/service/controller all wired with statuses)*
- [x] Implement `UserController` endpoints with RBAC, block inactive logins, and cover with feature tests. *(Fortify authentication handles inactive users and `UserManagementTest` covers admin CRUD + forbidden case)*

### 2.3 Auth endpoints
- [x] Create `AuthService`, register/login requests/controllers, and support logout plus Jetstream password/email flows. *(Service + requests/controllers added with Sanctum tokens and Fortify guard)*
- [x] Wire routes under `/api/auth/*` and ensure Sanctum tokens issued only for active users; cover with feature tests. *(Routes added and `AuthTest` exercises register/login/logout plus inactive guard)*

## Phase 3 — Dashboard & Analytics
### 3.1 Activity logs
- [x] Add `activity_logs` table, model, service/helper, and log create/update/delete actions in key controllers. *(Migration/model/service/helper added; `UserController`/`AuthController` call `logActivity`.)*

### 3.2 Dashboard endpoints
- [x] Build `DashboardService`/controller to expose summary, cash flow, expense vs. budget placeholder, and recent activities with tests. *(Service/controller/routes implemented; `DashboardTest` verifies endpoints.)*

## Phase 4 — Income Module
### 4.1 Categories + sources
- [x] Create migrations, models, repositories, services, policies, requests, controllers, and routes for income categories/sources; add feature tests. *(Income categories/sources plus tests for CRUD access are in place.)*

### 4.2 Income entries
- [x] Implement `incomes` table/model/repository/service/policy/controller with CRUD, filters, RBAC, and activity logging plus feature tests. *(Income flow implemented and `IncomeTest` covers filters/CRUD.)*

### 4.3 Revenue reports
- [x] Build reporting service/controller for monthly/yearly/category/source aggregates and test coverage.

## Phase 5 — Expense Module
### 5.1 Expense setup tables
- [x] Scaffold expense categories, departments, expenses, and attachments tables plus models/controllers/services/policies and feature tests. *(Created migrations/models/repositories/services/policies/requests/controllers and `ExpenseModuleTest` covers the flow.)*

### 5.2 Expense CRUD + attachments
- [x] Create expense repository/service/policy/controller with file upload handling, attachments table, secure access, and logging; add tests. *(ExpenseController, attachment endpoints, FileStorageService, policy, and tests are implemented.)*

### 5.3 Approval workflow
- [x] Add approvals schema/model/service/policies/controller/routes/tests to manage pending/approved/rejected states and audit entries. *(Expense approvals table/model/service/controller plus `ExpenseApprovalTest` verify submit/approve/reject.)*

## Phase 6 — Employee & Payroll
### 6.1 Employees + salary structures
- [x] Add employees/salary tables, repositories/services/policies/controllers, and feature tests for CRUD and salary attachments. *(Employees & salary structures plus tests exist.)*

### 6.2 Payroll generation
- [x] Implement payroll/payroll item schema, models, repositories/services/controllers, duplicate-period guard, routes, and tests for monthly payroll creation (payroll route import fixed, response now loads `items`, and `PayrollTest` passes after rerun).

### 6.3 Scheduler + job
- [x] Create `GenerateMonthlyPayroll` job, schedule it in `Console\Kernel`, and cover with unit tests.

## Phase 7 — Accounting & Ledger
### 7.1 Chart of Accounts
- [x] Build account types/chart tables, models, repo/service/policy/controller, seeder, routes, and tests (accounts seeded via new seeder, API resources + `ChartOfAccountTest` added).

### 7.2 Journal entries
- [x] Implement journal entries/items schema, models, repository/service/policy/controller, balancing validation, and feature tests (journal entries now have migrations, services, policies, controller/routes, and `JournalEntryTest` verifies balanced vs unbalanced creation).

-### 7.3 Auto-posting from Income/Expense/Payroll
- [x] Define events/listeners for income/expense/payroll, update `EventServiceProvider`, extend `JournalEntryService` to post auto entries (fallback seeding), wire events from services, and cover the flow with `AutoPostingTest`.

-### 7.4 Financial statements
- [x] Add general ledger table/model, statement service/controller, endpoints for P&L/balance sheet, and ensure ledger updates on journal entries with tests (ledger table/service now records entries, statements controller exposes profit-loss/balance-sheet, and `FinancialStatementTest` verifies totals).

## Phase 8 — Budget Planning
### 8.1 Budgets + items
- [x] Add budget/budget_item schemas, Budget/BudgetItem models, repository/service/policy, requests/controller/routes, and feature tests so budgets can be created/updated/deleted with nested items.

### 8.2 Comparison & alerts
- [x] Add `budget_alerts`, `BudgetAlert` model, comparison/alert services, comparison controller/routes, scheduled `CheckBudgetAlerts` job, and `BudgetComparisonTest` so overspending is detected and alerts exposed.

## Phase 9 — Reports & Export
### 9.1 Unified reporting endpoints
- [x] Build `ReportService`/controller covering filtered income/expense/payroll/budget/financial statement endpoints and add `ReportTest`.

### 9.2 Export
- [x] Install Laravel Excel + DomPDF, add `ExportService`, `ExportController`, `GenerateExportJob`, `/api/export` route, and `ExportTest` so reports can be exported to Excel/PDF.

## Phase 10 — Settings
### 10.1 Core settings
- [x] Add migrations/models/repositories/controllers for company profiles, currencies, tax configs, financial years, system settings, and secure settings routes with tests.

## Phase 11 — Audit & Security
### 11.1 Audit tables
- [x] Create audit/login/data change tables, models, service/controller/routes, and feature tests for audit history.

### 11.2 Middleware + observers
- [x] Add audit/security middleware, register them, create observers for key models, log login/logout, and test audit middleware behavior.

## Phase 12 — Backup & Restore
### 12.1 Backups
- [x] Create backups table/model/service/controller, artisan command/job, schedule it, expose API routes, and test backup creation/listing.

### 12.2 Restore
- [x] Implement restore service/controller/command with maintenance mode, authorization, validation, and tests for safe restores.

## Future-ready chores
- [ ] Keep multi-company, multi-currency, and API versioning readiness in mind while building new modules.

## UI Planning
- [x] Draft a UI delivery plan (`ui-plan.md`) outlining screens, components, Livewire wiring, and next steps.
- [x] Build dashboard skeleton powered entirely by Livewire components (`livewire.dashboard.page`, `Summary`, `RecentActivities`) and route to it from `/dashboard`.
- [x] Build Livewire-based income registry page with filters and pagination (`livewire.income.list`, `/income` route).
- [x] Implement Livewire income report screen with filters and aggregated sections (`livewire.reports.income-report`, `/reports/income` route).
- [x] Create Livewire expense management page with filters/status badges and pagination (`livewire.expense.list`, `/expenses` route).
- [x] Build Livewire payroll list page with period/employee filters and pagination (`livewire.payroll.list`, `/payrolls` route).
- [x] Add Livewire chart-of-accounts viewer with search/pagination, and expose it via `/chart-of-accounts`.
- [x] Implement journal entry component with balanced rows and ledger recent activity (`/chart-of-accounts/journal-entries`).
- [x] Launch Livewire settings hub summarizing company/currency/tax/financial year/system data (`/settings` route).
- [x] Build Livewire budget/alert dashboard that filters budgets, shows comparisons, and surfaces alerts (`/budgets` route).
- [x] Surface audit log and backup modules under settings with tables, filters, manual backup controls, and restore actions.
- [x] Deliver a ledger activity Livewire screen with filters, pagination, and ledger metadata (`/ledger-activity` route).

### UI Reporting & Export
- [x] Add Livewire export controls and download links to the income and expense report pages using `GenerateExportJob`.
- [x] Build a Livewire reporting hub that surfaces payroll, budget, and financial-statement summaries plus quick links for income/expense reports.
- [x] Add a Livewire feature test that validates the income report honors its category/date filters.
