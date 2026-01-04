# Project Guide for Incoming Agent

## Project at a Glance
- **Framework**: Laravel 12 + Jetstream (Livewire) with Sanctum/Super Admin features.
- **UI Stack**: Livewire page components drive all screens; no separate SPA. Navigation lives in `resources/views/navigation-menu.blade.php`.
- **Database**: Development uses SQLite; plan outlines Postgres for production. Seeders populate RBAC, accounting, finance, audit, backup, and settings data (look at `database/seeders/`).

## Current Focus
- UI now built with reusable `x-panel-section` cards (see `resources/views/components/panel-section.blade.php`).
- All major modules (dashboard, reporting, accounting, settings, budgets, income/expense/payroll) share panel layout, filters, and responsive tweaks.
- Navigation highlights Livewire routes using `request()->routeIs`; both desktop and mobile menus updated with active styles.

## Workstream Hints
- Phase guides and TODOs are captured in `todo.md`/`project-plan.md` and `ui-plan.md`.
- Livewire components are named `App\Http\Livewire\{Module}`; routes defined under `/routes/web.php` with UI-focused names (e.g., `ui.expenses.index`, `ui.accounting.journals`).
- Seeders key for demo data: `FinanceSeeder`, `AuditSeeder`, `BackupSeeder`, `SettingsSeeder`, `LedgerSeeder`. Run `php artisan migrate --seed` but watch for existing uniques.
- Styling tweaks should respect the new panel structure and mobile spacing adjustments already applied.

## Getting Unstuck
- For new UI work, wrap filters/tables with `x-panel-section` to keep consistency, reusing supplied Heroicons (look at Tailwind/heroicons solids in current templates).
- Update navigation helper functions (`$navStyle`, `$responsiveStyle`) if adding new Livewire pages.
- Always document fixes in TODO/plan files and update seed data if you need meaningful records for a screen.

## Next Steps (if unspecified)
1. Review `ui-plan.md` for planned screens and bring new components into the Livewire routing structure.
2. Ensure responsive behavior by testing narrow widths; the shared `panel-section` now includes sm/padding adjustments but additional spacing may be needed.
3. Keep communication minimal: mention tests not run when only UI changes made; describe command outputs when asked for migrations or seeds.
