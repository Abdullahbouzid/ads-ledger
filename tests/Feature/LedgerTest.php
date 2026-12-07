<?php

namespace Tests\Feature;

use App\Models\AdEntry;
use App\Models\Brand;
use App\Models\Payment;
use App\Models\Setting;
use App\Services\Ledger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LedgerTest extends TestCase
{
    use RefreshDatabase;

    private function ledger(): Ledger
    {
        return app(Ledger::class);
    }

    public function test_it_combines_entries_and_payments_into_a_balance(): void
    {
        $brand = Brand::factory()->create();

        AdEntry::factory()->for($brand)->create(['budget' => 100, 'spent' => 80]);
        AdEntry::factory()->for($brand)->create(['budget' => 50, 'spent' => 20]);

        Payment::factory()->create(['brand_id' => $brand->id, 'amount' => 50, 'currency' => 'USD']);
        Payment::factory()->create(['brand_id' => $brand->id, 'amount' => 132000, 'currency' => 'IQD']);

        $totals = $this->ledger()->totals($brand->id);

        $this->assertSame(150.0, $totals->budget);
        $this->assertSame(100.0, $totals->spent);
        $this->assertSame(2, $totals->entries);
        $this->assertSame(150.0, $totals->paid());
        $this->assertSame(-50.0, $totals->remainingUsd());
        $this->assertSame(1320, $totals->rate);
    }

    public function test_it_filters_by_period_start_date(): void
    {
        $brand = Brand::factory()->create();

        AdEntry::factory()->for($brand)->create(['spent' => 10, 'period_from' => '2025-01-10']);
        AdEntry::factory()->for($brand)->create(['spent' => 25, 'period_from' => '2025-06-10']);
        AdEntry::factory()->for($brand)->create(['spent' => 40, 'period_from' => '2025-12-10']);

        $totals = $this->ledger()->totals($brand->id, '2025-06-01', '2025-06-30');

        $this->assertSame(25.0, $totals->spent);
        $this->assertSame(1, $totals->entries);
    }

    public function test_it_groups_totals_by_brand(): void
    {
        $first = Brand::factory()->create();
        $second = Brand::factory()->create();

        AdEntry::factory()->for($first)->create(['spent' => 30]);
        AdEntry::factory()->for($second)->create(['spent' => 70]);
        Payment::factory()->create(['brand_id' => $second->id, 'amount' => 20]);

        $byBrand = $this->ledger()->totalsByBrand();

        $this->assertSame(30.0, $byBrand[$first->id]->spent);
        $this->assertSame(0.0, $byBrand[$first->id]->paid());
        $this->assertSame(70.0, $byBrand[$second->id]->spent);
        $this->assertSame(20.0, $byBrand[$second->id]->paid());
    }

    public function test_payments_without_a_brand_only_appear_in_the_company_total(): void
    {
        $brand = Brand::factory()->create();
        AdEntry::factory()->for($brand)->create(['spent' => 100]);
        Payment::factory()->create(['brand_id' => null, 'amount' => 40]);

        $this->assertSame(0.0, $this->ledger()->totals($brand->id)->paid());
        $this->assertSame(40.0, $this->ledger()->totals()->paid());
        $this->assertSame(60.0, $this->ledger()->totals()->remainingUsd());
    }

    public function test_it_uses_the_exchange_rate_from_settings(): void
    {
        Setting::put(Setting::EXCHANGE_RATE, '1500');

        $totals = $this->ledger()->totals();

        $this->assertSame(1500, $totals->rate);
        $this->assertSame(1500, Setting::exchangeRate());
    }

    public function test_monthly_spend_returns_one_entry_per_month(): void
    {
        $brand = Brand::factory()->create();
        AdEntry::factory()->for($brand)->create(['spent' => 60, 'period_from' => now()->startOfMonth()]);

        $series = $this->ledger()->monthlySpend(3);

        $this->assertCount(3, $series);
        $this->assertSame(60.0, $series[now()->format('Y-m')]);
    }
}
