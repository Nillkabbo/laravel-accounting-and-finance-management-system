# Project To-Do List

## ✅ Completed Phase 1-9 & 11-12 (Core Modules)
All core modules for Income, Expense, Payroll, Budget, Reports, Accounting, Audit, and Backups have been implemented and verified.

## 🚧 Phase 10 — Settings (Current Focus)

### 10.1 Core System Settings
- [ ] **Company Profile Manager**
    - [ ] Migration: `company_profiles` table
    - [ ] Model: `CompanyProfile`
    - [ ] Service/Repository/Controller
    - [ ] UI: Settings Hub Card & Edit Form
- [ ] **Currency Manager**
    - [ ] Migration: `currencies` table
    - [ ] Model: `Currency`
    - [ ] Service/Repository/Controller
    - [ ] UI: Settings Hub Card & CRUD Modal
- [ ] **Tax Configuration**
    - [ ] Migration: `tax_configurations` table
    - [ ] Model: `TaxConfiguration`
    - [ ] Service/Repository/Controller
    - [ ] UI: Settings Hub Card & CRUD Modal
- [ ] **Financial Years**
    - [ ] Migration: `financial_years` table
    - [ ] Model: `FinancialYear`
    - [ ] Logic: Close/Open Year
    - [ ] UI: Settings Hub Card & Manager
- [ ] **System Settings** (Key-Value)
    - [ ] Migration: `system_settings` table
    - [ ] Model: `SystemSetting`
    - [ ] UI: General Settings Form

### 10.2 Operational Settings (Partially Done)
- [x] **Departments Manager** (Backend + UI)
- [x] **Employee Manager** (Backend + UI + Roles + Salaries)
- [x] **Category Manager** (Income + Expense + Sources Unified UI)

## 🔮 Future Improvements

### UI / UX
- [x] **Settings Hub**: Integrated Grid Layout for all modules.
- [ ] **Dashboard**: Add more widgets (Profit/Loss Chart, Expense Breakdown).
- [ ] **Global Search**: Search across incomes, expenses, and employees.

### Advanced Features
- [ ] **Multi-Company Support**: Tenant isolation (add `company_id`).
- [ ] **Approvals**: Advanced approval chains for expenses.
- [ ] **Recurring Transactions**: Scheduled income/expense entries.
- [ ] **Subscription Module**: Management for SaaS billing.
- [ ] **API Versioning**: Structure for `/api/v1/` migration.
- [ ] **Webhooks**: Event-driven integrations.
