<?php

namespace App\Http\Livewire\Settings;

use App\Models\CompanyProfile;
use App\Models\Currency;
use App\Models\FinancialYear;
use App\Models\SystemSetting;
use App\Models\TaxConfiguration;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class SettingsHub extends Component
{
    public function render()
    {
        return view('livewire.settings.hub', [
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
