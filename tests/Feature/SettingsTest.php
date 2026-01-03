<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RoleSeeder::class,
            PermissionSeeder::class,
        ]);
    }

    public function test_super_admin_can_manage_settings_resources(): void
    {
        $role = Role::where('slug', 'super-admin')->first();
        $user = User::factory()->create();
        $user->roles()->attach($role);

        Sanctum::actingAs($user);

        $companyResponse = $this->postJson('/api/settings/company-profiles', [
            'name' => 'Primary HQ',
            'email' => 'info@example.com',
        ]);
        $companyResponse->assertCreated()->assertJsonPath('data.name', 'Primary HQ');
        $companyId = $companyResponse->json('data.id');
        $this->patchJson("/api/settings/company-profiles/{$companyId}", ['phone' => '123456'])->assertOk();

        $this->getJson('/api/settings/company-profiles')->assertOk();

        $currencyResponse = $this->postJson('/api/settings/currencies', [
            'code' => 'USD',
            'name' => 'US Dollar',
            'symbol' => '$',
            'exchange_rate' => 1,
            'is_default' => true,
        ]);
        $currencyId = $currencyResponse->json('data.id');
        $this->getJson('/api/settings/currencies')->assertOk();
        $this->patchJson("/api/settings/currencies/{$currencyId}", ['name' => 'Dollar'])->assertOk();

        $taxResponse = $this->postJson('/api/settings/tax-configurations', [
            'name' => 'VAT',
            'rate' => 0.15,
            'type' => 'percentage',
        ]);
        $taxId = $taxResponse->json('data.id');
        $this->patchJson("/api/settings/tax-configurations/{$taxId}", ['description' => 'Value added'])->assertOk();

        $yearResponse = $this->postJson('/api/settings/financial-years', [
            'name' => 'FY26',
            'start_date' => Carbon::now()->startOfYear()->toDateString(),
            'end_date' => Carbon::now()->endOfYear()->toDateString(),
        ]);
        $yearId = $yearResponse->json('data.id');
        $this->patchJson("/api/settings/financial-years/{$yearId}", ['is_active' => true])->assertOk();
        $this->patchJson("/api/settings/financial-years/{$yearId}/activate")->assertOk();

        $settingResponse = $this->postJson('/api/settings/system-settings', [
            'key' => 'timezone',
            'value' => 'UTC',
            'type' => 'string',
        ]);
        $settingId = $settingResponse->json('data.id');
        $this->patchJson("/api/settings/system-settings/{$settingId}", ['value' => 'UTC+0'])->assertOk();
        $this->getJson('/api/settings/system-settings')->assertOk();
    }
}
