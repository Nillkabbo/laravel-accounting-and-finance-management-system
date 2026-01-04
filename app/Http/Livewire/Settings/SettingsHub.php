<?php

namespace App\Http\Livewire\Settings;

use App\Models\CompanyProfile;
use App\Models\Currency;
use App\Models\Department;
use App\Models\Employee;
use App\Models\ExpenseCategory;
use App\Models\FinancialYear;
use App\Models\IncomeCategory;
use App\Models\IncomeSource;
use App\Models\SystemSetting;
use App\Models\TaxConfiguration;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class SettingsHub extends Component
{
    public function render()
    {
        return view('livewire.settings.hub', [
            'departments' => Schema::hasTable((new Department)->getTable())
                ? Department::orderBy('name')->get()
                : collect(),
            'employees' => Schema::hasTable((new Employee)->getTable())
                ? Employee::with('user')->get()
                : collect(),
            'categories' => collect()
                ->concat(Schema::hasTable('income_categories') ? IncomeCategory::all() : [])
                ->concat(Schema::hasTable('expense_categories') ? ExpenseCategory::all() : [])
                ->concat(Schema::hasTable('income_sources') ? IncomeSource::all() : []),
            'companyProfiles' => Schema::hasTable((new CompanyProfile)->getTable())
                ? CompanyProfile::orderBy('name')->get()
                : collect(),
            'currencies' => Schema::hasTable((new Currency)->getTable())
                ? Currency::orderBy('code')->get()
                : collect(),
            'taxConfigs' => Schema::hasTable((new TaxConfiguration)->getTable())
                ? TaxConfiguration::orderBy('name')->get()
                : collect(),
            'financialYears' => Schema::hasTable((new FinancialYear)->getTable())
                ? FinancialYear::orderByDesc('start_date')->get()
                : collect(),
            'systemSettings' => Schema::hasTable((new SystemSetting)->getTable())
                ? SystemSetting::orderBy('key')->get()
                : collect(),
        ]);
    }
}
