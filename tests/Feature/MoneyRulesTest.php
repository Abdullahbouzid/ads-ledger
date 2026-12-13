<?php

namespace Tests\Feature;

use App\Models\AdEntry;
use App\Models\Brand;
use App\Models\Payment;
use App\Models\Setting;
use App\Services\Ledger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Locks the money rules: USD/LYD conversion, budget vs spent, and what "paid" means.
 */
class MoneyRulesTest extends TestCase
{
    use RefreshDatabase;

    private Brand $brand;

    protected function setUp(): void
    {
        parent::setUp();

        Setting::put('exchange_rate', 4.85);
        $this->brand = Brand::create(['name' => 'TEST PAGE', 'color' => '#123456']);
    }

    public function test_budget_is_the_allocated_value_and_spent_is_the_final_value(): void
    {
        AdEntry::create([
            'brand_id' => $this->brand->id,
            'budget' => 100,
            'spent' => 99.94,
            'exchange_rate' => 4.85,
            'period_from' => '2025-06-01',
            'status' => 'completed',
        ]);

        $totals = app(Ledger::class)->totals($this->brand->id);

        $this->assertSame(100.0, $totals->budget);
        $this->assertSame(99.94, $totals->spent);
        $this->assertSame(0.06, $totals->budgetLeft());
        $this->assertSame(484.71, $totals->spentLyd);
    }

    public function test_lyd_total_equals_the_sum_of_the_rounded_rows(): void
    {
        foreach ([49.95, 99.99, 24.90, 49.87] as $spent) {
            AdEntry::create([
                'brand_id' => $this->brand->id,
                'budget' => 50,
                'spent' => $spent,
                'exchange_rate' => 4.8555,
                'period_from' => '2025-06-01',
                'status' => 'completed',
            ]);
        }

        $entries = AdEntry::all();
        $expected = round($entries->sum(fn (AdEntry $entry) => $entry->spentLyd()), 2);

        $this->assertSame($expected, app(Ledger::class)->totals($this->brand->id)->spentLyd);
        $this->assertSame($expected, app(Ledger::class)->totalsByBrand()->get($this->brand->id)->spentLyd);
    }

    public function test_each_ad_keeps_the_rate_it_was_created_with(): void
    {
        AdEntry::create([
            'brand_id' => $this->brand->id,
            'budget' => 100,
            'spent' => 100,
            'exchange_rate' => 5.5,
            'period_from' => '2025-06-01',
        ]);

        Setting::put('exchange_rate', 7.0);

        $entry = AdEntry::first();

        $this->assertSame(5.5, $entry->rate());
        $this->assertSame(550.0, $entry->spentLyd());
        $this->assertSame(550.0, app(Ledger::class)->totals($this->brand->id)->spentLyd);
    }

    public function test_ads_without_a_rate_fall_back_to_the_default_rate(): void
    {
        AdEntry::create([
            'brand_id' => $this->brand->id,
            'budget' => 10,
            'spent' => 10,
            'exchange_rate' => null,
            'period_from' => '2025-06-01',
        ]);

        $this->assertSame(4.85, AdEntry::first()->rate());
        $this->assertSame(48.5, AdEntry::first()->spentLyd());
    }

    public function test_usd_payments_are_converted_to_dinars_with_their_own_rate(): void
    {
        Payment::create([
            'brand_id' => $this->brand->id,
            'label' => 'دفعة أولى',
            'amount' => 500,
            'currency' => 'USD',
            'exchange_rate' => 5,
            'paid_at' => '2025-01-10',
        ]);

        $payment = Payment::first();

        $this->assertSame(500.0, $payment->usdAmount());
        $this->assertSame(2500.0, $payment->lydAmount());
    }

    public function test_dinar_payments_are_converted_to_dollars_with_their_own_rate(): void
    {
        Payment::create([
            'brand_id' => $this->brand->id,
            'label' => 'دفعة أولى',
            'amount' => 50,
            'currency' => 'LYD',
            'exchange_rate' => 5,
            'paid_at' => '2025-01-10',
        ]);

        $payment = Payment::first();

        $this->assertSame(10.0, $payment->usdAmount());
        $this->assertSame(50.0, $payment->lydAmount());
    }

    public function test_a_payment_without_a_rate_uses_the_default_rate(): void
    {
        Payment::create([
            'brand_id' => $this->brand->id,
            'label' => 'دفعة أولى',
            'amount' => 485,
            'currency' => 'LYD',
            'exchange_rate' => 0,
            'paid_at' => '2025-01-10',
        ]);

        $totals = app(Ledger::class)->totals($this->brand->id);

        $this->assertSame(100.0, $totals->paidUsd);
        $this->assertSame(485.0, $totals->paidLyd);
    }

    public function test_remaining_is_spent_minus_paid_and_ignores_the_budget(): void
    {
        AdEntry::create([
            'brand_id' => $this->brand->id,
            'budget' => 400,
            'spent' => 350,
            'exchange_rate' => 4.85,
            'period_from' => '2025-06-01',
        ]);

        Payment::create([
            'brand_id' => $this->brand->id,
            'label' => 'دفعة أولى',
            'amount' => 100,
            'currency' => 'USD',
            'exchange_rate' => 4.85,
            'paid_at' => '2025-06-05',
        ]);

        $totals = app(Ledger::class)->totals($this->brand->id);

        $this->assertSame(250.0, $totals->remainingUsd());
        $this->assertSame(1212.5, $totals->remainingLyd());
        $this->assertSame(50.0, $totals->budgetLeft());
    }

    public function test_company_totals_include_the_general_account_payments(): void
    {
        AdEntry::create([
            'brand_id' => $this->brand->id,
            'budget' => 100,
            'spent' => 100,
            'exchange_rate' => 4.85,
            'period_from' => '2025-06-01',
        ]);

        Payment::create([
            'brand_id' => null,
            'label' => 'دفعة أولى',
            'amount' => 500,
            'currency' => 'USD',
            'exchange_rate' => 4.85,
            'paid_at' => '2025-06-05',
        ]);

        $this->assertSame(0.0, app(Ledger::class)->totals($this->brand->id)->paidUsd);
        $this->assertSame(500.0, app(Ledger::class)->totals()->paidUsd);
        $this->assertSame(2425.0, app(Ledger::class)->totals()->paidLyd);
    }
}
