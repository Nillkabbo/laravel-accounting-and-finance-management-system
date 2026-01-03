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
- [ ] Build RBAC schema (roles, permissions, role_user, permission_role), models, relationships, and seeders for baseline roles/permissions.
- [ ] Extend `User` model to link roles/permissions and confirm assignment works.

### 2.2 User management
- [ ] Add `status` enum on `users`, and implement repository/service/policy layer for user CRUD with Store/Update requests.
- [ ] Implement `UserController` endpoints with RBAC, block inactive logins, and cover with feature tests.

### 2.3 Auth endpoints
- [ ] Create `AuthService`, register/login requests/controllers, and support logout plus Jetstream password/email flows.
- [ ] Wire routes under `/api/auth/*` and ensure Sanctum tokens issued only for active users; cover with feature tests.

## Phase 3 — Dashboard & Analytics
### 3.1 Activity logs
- [ ] Add `activity_logs` table, model, service/helper, and log create/update/delete actions in key controllers.

### 3.2 Dashboard endpoints
- [ ] Build `DashboardService`/controller to expose summary, cash flow, expense vs. budget placeholder, and recent activities with tests.

## Phase 4 — Income Module
### 4.1 Categories + sources
- [ ] Create migrations, models, repositories, services, policies, requests, controllers, and routes for income categories/sources; add feature tests.

### 4.2 Income entries
- [ ] Implement `incomes` table/model/repository/service/policy/controller with CRUD, filters, RBAC, and activity logging plus feature tests.

### 4.3 Revenue reports
- [ ] Build reporting service/controller for monthly/yearly/category/source aggregates and test coverage.

## Phase 5 — Expense Module
### 5.1 Expense setup tables
- [ ] Scaffold expense categories, departments, expenses, and attachments tables plus models/controllers/services/policies and feature tests.

### 5.2 Expense CRUD + attachments
- [ ] Create expense repository/service/policy/controller with file upload handling, attachments table, secure access, and logging; add tests.

### 5.3 Approval workflow
- [ ] Add approvals schema/model/service/policies/controller/routes/tests to manage pending/approved/rejected states and audit entries.

## Phase 6 — Employee & Payroll
### 6.1 Employees + salary structures
- [ ] Add employees/salary tables, repositories/services/policies/controllers, and feature tests for CRUD and salary attachments.

### 6.2 Payroll generation
- [ ] Implement payroll/payroll item schema, models, repositories/services/controllers, duplicate-period guard, routes, and tests for monthly payroll creation.

### 6.3 Scheduler + job
- [ ] Create `GenerateMonthlyPayroll` job, schedule it in `Console\Kernel`, and cover with unit tests.

## Phase 7 — Accounting & Ledger
### 7.1 Chart of Accounts
- [ ] Build account types/chart tables, models, repo/service/policy/controller, seeder, routes, and tests.

### 7.2 Journal entries
- [ ] Implement journal entries/items schema, models, repository/service/policy/controller, balancing validation, and feature tests.

### 7.3 Auto-posting from Income/Expense/Payroll
- [ ] Define events/listeners for income/expense/payroll, update `EventServiceProvider`, and have `JournalEntryService` auto-post with tests.

### 7.4 Financial statements
- [ ] Add general ledger table/model, statement service/controller, endpoints for P&L/balance sheet, and ensure ledger updates on journal entries with tests.

## Phase 8 — Budget Planning
### 8.1 Budgets + items
- [ ] Add budget/budget_item schemas, models, repo/service/policy/controller/routes, and feature tests for budget creation per period.

### 8.2 Comparison & alerts
- [ ] Create budget_alert schema/model, comparison/alert services/controllers, alert job scheduled in `Kernel`, and tests for overspending alerts.

## Phase 9 — Reports & Export
### 9.1 Unified reporting endpoints
- [ ] Build `ReportService`/controller with filtered income/expense/payroll/budget/financial statement endpoints and tests.

### 9.2 Export
- [ ] Install Laravel Excel + PDF driver, add export service/controller/job, routes, and tests for downloadable reports.

## Phase 10 — Settings
### 10.1 Core settings
- [ ] Add migrations/models/repositories/controllers for company profiles, currencies, tax configs, financial years, system settings, and secure settings routes with tests.

## Phase 11 — Audit & Security
### 11.1 Audit tables
- [ ] Create audit/login/data change tables, models, service/controller/routes, and feature tests for audit history.

### 11.2 Middleware + observers
- [ ] Add audit/security middleware, register them, create observers for key models, log login/logout, and test audit middleware behavior.

## Phase 12 — Backup & Restore
### 12.1 Backups
- [ ] Create backups table/model/service/controller, artisan command/job, schedule it, expose API routes, and test backup creation/listing.

### 12.2 Restore
- [ ] Implement restore service/controller/command with maintenance mode, authorization, validation, and tests for safe restores.

## Future-ready chores
- [ ] Keep multi-company, multi-currency, and API versioning readiness in mind while building new modules.
