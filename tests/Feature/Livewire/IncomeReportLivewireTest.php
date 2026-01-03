<?php

namespace Tests\Feature\Livewire;

use App\Http\Livewire\Reports\IncomeReport;
use App\Models\Income;
use App\Models\IncomeCategory;
use App\Models\IncomeSource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class IncomeReportLivewireTest extends TestCase
{
    use RefreshDatabase;

    public function test_income_report_filters_by_category_and_date_range(): void
    {
        $user = User::factory()->create();
        $category = IncomeCategory::create(['name' => 'Consulting']);
        $otherCategory = IncomeCategory::create(['name' => 'Subscription']);
        $source = IncomeSource::create(['name' => 'Stripe']);

        Income::create([
            'date' => now()->subDays(5)->toDateString(),
            'amount' => 150.00,
            'category_id' => $category->id,
            'source_id' => $source->id,
            'user_id' => $user->id,
        ]);

        Income::create([
            'date' => now()->subDays(10)->toDateString(),
            'amount' => 300.00,
            'category_id' => $otherCategory->id,
            'source_id' => $source->id,
            'user_id' => $user->id,
        ]);

        $from = now()->subMonth()->toDateString();
        $to = now()->toDateString();

        Livewire::test(IncomeReport::class)
            ->set('from', $from)
            ->set('to', $to)
            ->set('categoryId', $category->id)
            ->assertViewHas('monthly', function ($monthly) {
                return count($monthly) === 1 && (float) $monthly[0]['total'] === 150.0;
            });
    }
}
