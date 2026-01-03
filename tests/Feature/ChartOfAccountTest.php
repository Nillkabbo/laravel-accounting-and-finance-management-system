<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ChartOfAccountTest extends TestCase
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

    public function test_super_admin_can_manage_chart_of_accounts(): void
    {
        $role = Role::where('slug', 'super-admin')->first();
        $user = User::factory()->create();
        $user->roles()->attach($role);

        Sanctum::actingAs($user);

        $typeResponse = $this->postJson('/api/account-types', [
            'name' => 'Expense',
            'slug' => 'expense-chart',
            'normal_balance' => 'debit',
        ]);

        $typeResponse->assertCreated();

        $accountTypeId = $typeResponse->json('data.id');

        $chartResponse = $this->postJson('/api/chart-of-accounts', [
            'code' => '5011',
            'name' => 'Payroll Expense',
            'account_type_id' => $accountTypeId,
        ]);

        $chartResponse->assertCreated();

        $chartId = $chartResponse->json('data.id');

        $this->getJson('/api/chart-of-accounts')->assertOk();
        $this->getJson("/api/chart-of-accounts/{$chartId}")->assertOk();

        $this->putJson("/api/chart-of-accounts/{$chartId}", [
            'code' => '5011',
            'name' => 'Updated Payroll Expense',
            'account_type_id' => $accountTypeId,
            'balance' => 2500,
        ])->assertOk();

        $this->deleteJson("/api/chart-of-accounts/{$chartId}")->assertOk();
        $this->deleteJson("/api/account-types/{$accountTypeId}")->assertOk();
    }
}
