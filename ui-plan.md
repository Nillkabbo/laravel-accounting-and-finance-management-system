# UI Planning for Laravel Accounting & Finance System

## Vision & Scope
- Reuse the existing Laravel backend + Jetstream/Livewire auth; no separate SPA.
- Deliver an admin-style interface for accounting, budgets, payroll, reports, and system management while keeping data access in sync with current API/services.
- Align UI screens with API modules to minimize new endpoints; each Livewire component calls the services that already support CRUD, reports, audit, and backup workflows.

## Stack & Conventions
- **Framework**: Laravel 12 + Jetstream Livewire for page scaffolding.
- **State & Data Flow**: Livewire components hydrate from services via API-style backend calls; shared traits/helpers (e.g., standardized responses) propagate success/error state.
- **Styling**: Use Tailwind CSS (default Jetstream stack) with reusable utility classes, spacing tokens, and layout primitives (`app-layout`, `panel`, `float-card`).
- **Layout**: Global app shell with collapsible sidebar, top navbar with notifications/profile, and a breadcrumb component; responsive breakpoints for desktop/tablet.
- **UX Patterns**: Consistent button/alert states, confirmation modals for destructive actions, paginated tables with search/filters, and inline loaders for background jobs.

## Pages & Components
1. **Authentication / Shell**
   - Jetstream handles login/register; extend Livewire dashboard layout to include sidebar/nav sections.
   - Add `Breadcrumb` Livewire component and `StatusBadge` for record states.
2. **Dashboard**
   - `DashboardSummaryCard`: metric tiles (income, expenses, profit, payroll).
   - `CashFlowChart` & `BudgetStatusTable` pulling ready-made aggregates.
   - `RecentActivitiesPanel` fed by audit logs.
3. **Income & Expense**
   - `IncomeList`, `IncomeForm`, `ExpenseList`, `ExpenseForm` components sharing filter controls and Livewire `wire:model` filtering.
   - Support attachments via Livewire upload features and display upload queue.
   - Approval workflow modal for expense approvals with select status actions.
4. **Payroll & Employees**
   - Employee directory with salary structure toggles.
   - Payroll generation form (month, year, preview) and ledger list showing generated items.
   - Livewire payroll list screen with filters for period, employee, and status plus pagination.
5. **Accounting & Budget**
   - Chart of accounts list/search component, journal entry builder with auto-balancing rows, ledger activity list.
   - Budgets list with nested budget items editable inline; alerts board showing overspending (leveraging budget alerts data).
6. **Reports & Export**
   - Filter panel for income/expense/payroll/budget reports and export buttons (Excel/PDF) that dispatch export jobs.
   - Livewire-driven income reporting view that mirrors the backend aggregates and reporting filters.
   - Financial statements viewer with date selectors.
7. **Settings & System**
   - Settings hub (company profile, currency, tax, financial year, system settings) using tabs or accordion.
   - Audit & login history tables with pagination and filters.
   - Backup/Restore page showing metadata, manual backup button, and restore workflow with confirmation modal plus maintenance notice.

## Supporting Bits
- **Livewire Modules** grouped under `App\Http\Livewire` (e.g., `Reports\IncomeReportTable`, `Settings\SystemSettingForm`).
- **Notifications** use Jetstream `flash` or Livewire events to show success/error toasts.
- **Routing** remains API-only; navigation links call Livewire components inside Jetstream routes (e.g., `/dashboard`, `/income`, `/reports`), defined in `routes/web.php` with `Route::middleware(['auth','verified'])->group(...)`.
- **Testing** plan: use Laravel Dusk or Livewire test utilities to verify key interactions (filters, submissions, modals), complementing existing backend tests.

## Next Steps
1. [x] Review and approve this UI plan with stakeholders.
2. [x] Define data contracts for Livewire props & actions.
3. [x] Sketch layout before implementation.
4. [x] Introduce the first Livewire component (Dashboard).
5. [ ] **Focus**: Implement remaining Settings Hub modules (Company, Tax, Currency).
6. [ ] **Focus**: Enhance Dashboard widgets with real charts.
