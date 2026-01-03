<?php

namespace Tests\Feature;

use App\Models\Income;
use App\Models\IncomeCategory;
use App\Models\IncomeSource;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class IncomeReportingTest extends TestCase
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

    public function test_accountant_can_view_income_reports(): void
    {
        $user = User::factory()->create();
        $user->assignRole('accountant');

        Sanctum::actingAs($user);

        $categoryA = IncomeCategory::create(['name' => 'Consulting']);
        $categoryB = IncomeCategory::create(['name' => 'Licensing']);

        $sourceA = IncomeSource::create(['name' => 'Stripe']);
        $sourceB = IncomeSource::create(['name' => 'Bank Transfer']);

        Income::create([
            'date' => Carbon::parse('2026-01-15'),
            'amount' => 200,
            'category_id' => $categoryA->id,
            'source_id' => $sourceA->id,
            'user_id' => $user->id,
        ]);

        Income::create([
            'date' => Carbon::parse('2026-02-05'),
            'amount' => 150,
            'category_id' => $categoryB->id,
            'source_id' => $sourceA->id,
            'user_id' => $user->id,
        ]);

        Income::create([
            'date' => Carbon::parse('2026-02-21'),
            'amount' => 250,
            'category_id' => $categoryA->id,
            'source_id' => $sourceB->id,
            'user_id' => $user->id,
        ]);

        $response = $this->getJson('/api/reports/incomes');

        $response->assertOk()->assertJsonStructure([
            'data' => [
                'monthly',
                'yearly',
                'by_category',
                'by_source',
            ],
        ]);

        $data = $response->json('data');

        $this->assertCount(2, $data['monthly']);
        $this->assertEquals('2026-01', $data['monthly'][0]['period']);
        $this->assertEquals(200.0, $data['monthly'][0]['total']);
        $this->assertEquals('2026-02', $data['monthly'][1]['period']);
        $this->assertEquals(400.0, $data['monthly'][1]['total']);

        $this->assertCount(1, $data['yearly']);
        $this->assertEquals('2026', $data['yearly'][0]['year']);
        $this->assertEquals(600.0, $data['yearly'][0]['total']);

        $this->assertCount(2, $data['by_category']);
        $this->assertEquals('Consulting', $data['by_category'][0]['category']);
        $this->assertEquals(450.0, $data['by_category'][0]['total']);
        $this->assertEquals('Licensing', $data['by_category'][1]['category']);
        $this->assertEquals(150.0, $data['by_category'][1]['total']);

        $this->assertCount(2, $data['by_source']);
        $this->assertEquals('Stripe', $data['by_source'][0]['source']);
        $this->assertEquals(350.0, $data['by_source'][0]['total']);
        $this->assertEquals('Bank Transfer', $data['by_source'][1]['source']);
        $this->assertEquals(250.0, $data['by_source'][1]['total']);
    }

    public function test_viewer_cannot_access_income_reports(): void
    {
        $user = User::factory()->create();
        $user->assignRole('viewer');

        Sanctum::actingAs($user);

        $this->getJson('/api/reports/incomes')->assertForbidden();
    }
}
