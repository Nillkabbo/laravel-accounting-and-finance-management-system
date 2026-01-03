<?php

namespace Tests\Feature;

use App\Models\Income;
use App\Models\IncomeCategory;
use App\Models\IncomeSource;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RevenueReportTest extends TestCase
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

    public function test_income_report_exposes_monthly_yearly_and_grouped_totals(): void
    {
        $user = $this->superAdmin();
        Sanctum::actingAs($user);

        $category1 = IncomeCategory::create(['name' => 'Sales']);
        $category2 = IncomeCategory::create(['name' => 'Consulting']);

        $source1 = IncomeSource::create(['name' => 'Bank Transfer']);
        $source2 = IncomeSource::create(['name' => 'Cash']);

        Income::create([
            'date' => '2026-01-15',
            'amount' => 100,
            'category_id' => $category1->id,
            'source_id' => $source1->id,
            'user_id' => $user->id,
        ]);

        Income::create([
            'date' => '2026-01-25',
            'amount' => 200,
            'category_id' => $category2->id,
            'source_id' => $source2->id,
            'user_id' => $user->id,
        ]);

        Income::create([
            'date' => '2026-02-01',
            'amount' => 300,
            'category_id' => $category1->id,
            'source_id' => $source1->id,
            'user_id' => $user->id,
        ]);

        $response = $this->getJson('/api/reports/incomes');

        $response->assertOk()
            ->assertJsonPath('data.monthly.0.period', '2026-01')
            ->assertJsonPath('data.monthly.0.total', 300)
            ->assertJsonPath('data.monthly.1.period', '2026-02')
            ->assertJsonPath('data.monthly.1.total', 300)
            ->assertJsonPath('data.yearly.0.year', '2026')
            ->assertJsonPath('data.yearly.0.total', 600)
            ->assertJsonPath('data.by_category.0.category_id', $category1->id)
            ->assertJsonPath('data.by_category.0.total', 400)
            ->assertJsonPath('data.by_category.1.category_id', $category2->id)
            ->assertJsonPath('data.by_category.1.total', 200)
            ->assertJsonPath('data.by_source.0.source_id', $source1->id)
            ->assertJsonPath('data.by_source.0.total', 400)
            ->assertJsonPath('data.by_source.1.source_id', $source2->id)
            ->assertJsonPath('data.by_source.1.total', 200);
    }

    public function test_income_report_filters_by_category_and_source(): void
    {
        $user = $this->superAdmin();
        Sanctum::actingAs($user);

        $category = IncomeCategory::create(['name' => 'Services']);
        $source = IncomeSource::create(['name' => 'Mobile']);

        Income::create([
            'date' => '2026-03-01',
            'amount' => 250,
            'category_id' => $category->id,
            'source_id' => $source->id,
            'user_id' => $user->id,
        ]);

        $response = $this->getJson("/api/reports/incomes?category_id={$category->id}&source_id={$source->id}");

        $response->assertOk()
            ->assertJsonCount(1, 'data.by_category')
            ->assertJsonCount(1, 'data.by_source')
            ->assertJsonPath('data.by_category.0.category_id', $category->id)
            ->assertJsonPath('data.by_source.0.source_id', $source->id);
    }

    private function superAdmin(): User
    {
        $role = Role::where('slug', 'super-admin')->firstOrFail();
        $user = User::factory()->create();
        $user->roles()->syncWithoutDetaching([$role->id]);

        return $user;
    }
}
