# Laravel Accounting & Finance Management System

A robust, modular, and double-entry accounting system built with Laravel 12, Jetstream, and Livewire.

## 🚀 Features

### 📊 Dashboard & Analytics
- Real-time financial summary (Income, Expense, Profit).
- Cash Flow visibility.
- Recent activity analytics.

### 💰 Finance Modules
- **Income Manager**: Track revenue sources, categorizations, and automated journal entries.
- **Expense Manager**: Manage expenses, attachments, and departmental allocations.
- **Payroll System**: Manage employees, salary structures, and generate monthly payrolls with accounting integration.
- **Budgeting**: Set monthly/yearly budgets and track variance with alerts.

### 📒 Accounting Core
- **Chart of Accounts**: Full double-entry ledger system.
- **Journal Entries**: Manual and automated entry creation.
- **Ledger Activity**: Detailed transaction history.
- **Financial Reports**: Income Statement, Profit & Loss.

### ⚙️ Operational Settings
- **Department Manager**: Organize company structure.
- **Employee Manager**: Manage users, roles, and compensation.
- **Category Manager**: Unified control for Income/Expense categories and sources.
- **Settings Hub**: Centralized configuration for system preferences (in progress).

### 🛡 Security & Audit
- **Audit Logs**: Track critical system actions.
- **Backups**: Database backup and restore functionality.
- **RBAC**: Role-Based Access Control (Admin, Accountant, Manager, Employee).

## 🛠 Technology Stack
- **Backend**: Laravel 12
- **Frontend**: Livewire + Blade + Tailwind CSS
- **Database**: PostgreSQL / SQLite (Dev)
- **Auth**: Jetstream + Sanctum

## 📦 Installation

1. **Clone the repository**
   ```bash
   git clone <repo-url>
   cd laravel-accounting-system
   ```

2. **Install Dependencies**
   ```bash
   composer install
   npm install && npm run build
   ```

3. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Configure your database credentials in `.env`*

4. **Migrate & Seed**
   ```bash
   php artisan migrate --seed
   ```

5. **Run the Application**
   ```bash
   php artisan serve
   ```

## 📝 License
This software is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
# laravel-accounting-and-finance-management-system
