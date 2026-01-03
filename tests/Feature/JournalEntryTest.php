<?php

namespace Tests\Feature;

use App\Models\ChartOfAccount;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\ChartOfAccountSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class JournalEntryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RoleSeeder::class,
            PermissionSeeder::class,
            ChartOfAccountSeeder::class,
        ]);
    }

    public function test_super_admin_can_create_balanced_journal_entry(): void
    {
        Sanctum::actingAs($this->superAdmin());

        $asset = ChartOfAccount::where('code', '1010')->firstOrFail();
        $liability = ChartOfAccount::where('code', '2010')->firstOrFail();

        $this->postJson('/api/journal-entries', [
            'date' => now()->toDateString(),
            'description' => 'Payroll accrual',
            'items' => [
                [
                    'chart_of_account_id' => $asset->id,
                    'debit' => 6000,
                    'credit' => 0,
                ],
                [
                    'chart_of_account_id' => $liability->id,
                    'debit' => 0,
                    'credit' => 6000,
                ],
            ],
        ])->assertCreated()
            ->assertJsonStructure(['data' => ['id', 'entry_number', 'items']]);
    }

    public function test_unbalanced_journal_entry_is_rejected(): void
    {
        Sanctum::actingAs($this->superAdmin());

        $asset = ChartOfAccount::where('code', '1010')->firstOrFail();
        $liability = ChartOfAccount::where('code', '2010')->firstOrFail();

        $this->postJson('/api/journal-entries', [
            'date' => now()->toDateString(),
            'items' => [
                [
                    'chart_of_account_id' => $asset->id,
                    'debit' => 5000,
                    'credit' => 0,
                ],
                [
                    'chart_of_account_id' => $liability->id,
                    'debit' => 0,
                    'credit' => 4000,
                ],
            ],
        ])->assertStatus(400)
            ->assertJson(['success' => false, 'message' => 'Debits and credits must be balanced.']);
    }

    private function superAdmin(): User
    {
        $role = Role::where('slug', 'super-admin')->first();
        $user = User::factory()->create();

        if ($role) {
            $user->roles()->attach($role);
        }

        return $user;
    }
}
