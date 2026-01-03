<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use App\Models\Currency;
use App\Models\FinancialYear;
use App\Models\SystemSetting;
use App\Models\TaxConfiguration;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class SettingsSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        if (Schema::hasTable((new CompanyProfile())->getTable())) {
            CompanyProfile::updateOrCreate(
                ['name' => 'Riverdale Finance'],
                [
                    'address' => '123 Main Street',
                    'phone' => '555-0199',
                    'email' => 'hello@example.com',
                    'tax_id' => 'VAT-12435',
                    'website' => 'https://riverdale.finance',
                ]
            );
        }

        if (Schema::hasTable((new Currency())->getTable())) {
            Currency::updateOrCreate(
                ['code' => 'USD'],
                [
                    'name' => 'US Dollar',
                    'symbol' => '$',
                    'exchange_rate' => 1,
                    'is_default' => true,
                ]
            );
            Currency::updateOrCreate(
                ['code' => 'EUR'],
                [
                    'name' => 'Euro',
                    'symbol' => '€',
                    'exchange_rate' => 1.1,
                    'is_default' => false,
                ]
            );
        }

        if (Schema::hasTable((new TaxConfiguration())->getTable())) {
            TaxConfiguration::updateOrCreate(
                ['name' => 'VAT'],
                ['rate' => 15.0, 'type' => 'percentage', 'description' => 'Standard VAT']
            );
        }

        if (Schema::hasTable((new FinancialYear())->getTable())) {
            $start = now()->startOfYear()->toDateTimeString();
            $end = now()->endOfYear()->toDateTimeString();

            $year = FinancialYear::firstOrNew([
                'start_date' => $start,
                'end_date' => $end,
            ]);

            $year->name = now()->year.' FY';
            $year->is_active = true;
            $year->save();
        }

        if (Schema::hasTable((new SystemSetting())->getTable())) {
            SystemSetting::updateOrCreate(
                ['key' => 'maintenance_mode'],
                ['value' => 'disabled', 'type' => 'string']
            );
            SystemSetting::updateOrCreate(
                ['key' => 'default_timezone'],
                ['value' => config('app.timezone'), 'type' => 'string']
            );
        }
    }
}
