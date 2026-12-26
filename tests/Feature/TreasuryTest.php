<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Payment;
use App\Models\Treasury;
use App\Models\TreasuryTransaction;
use App\Models\User;
use App\Services\Ledger;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TreasuryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_a_treasury_can_be_created_and_updated(): void
    {
        $this->post('/treasuries', [
            'name' => 'خزينة المصرف',
            'type' => 'bank',
            'opening_balance' => 100,
        ])->assertRedirect(route('treasuries.index'));

        $treasury = Treasury::sole();

        $this->assertSame('bank', $treasury->type);
        $this->assertSame('USD', $treasury->currency);
        $this->assertSame('khzyn-almsrf', $treasury->slug);
        $this->assertSame(100.0, (float) $treasury->opening_balance);

        $this->put("/treasuries/{$treasury->slug}", [
            'name' => 'خزينة الكاش',
            'type' => 'cash',
            'currency' => 'LYD',
            'opening_balance' => 0,
        ])->assertRedirect(route('treasuries.index'));

        $this->assertSame('cash', $treasury->fresh()->type);
        $this->assertSame('LYD', $treasury->fresh()->currency);
    }

    public function test_the_type_must_be_supported(): void
    {
        $this->post('/treasuries', ['name' => 'خزينة', 'type' => 'crypto'])
            ->assertSessionHasErrors('type');
    }

    public function test_a_cash_treasury_defaults_to_dinars(): void
    {
        $treasury = Treasury::factory()->create(['type' => 'cash']);

        $this->assertSame('LYD', $treasury->currency);
        $this->assertSame('دينار ليبي (LYD)', $treasury->currency_label);
    }

    public function test_a_payment_moves_money_between_the_card_and_the_cash_box(): void
    {
        $brand = Brand::factory()->create();
        $card = Treasury::factory()->create(['type' => 'bank', 'currency' => 'USD']);
        $cash = Treasury::factory()->create(['type' => 'cash', 'currency' => 'LYD']);

        Payment::factory()->create([
            'brand_id' => $brand->id,
            'treasury_id' => $card->id,
            'settlement_treasury_id' => $cash->id,
            'amount' => 100,
            'currency' => 'USD',
            'exchange_rate' => 5,
        ]);

        $rows = app(Ledger::class)->treasuries()->keyBy(fn ($row) => $row['treasury']->id);

        $this->assertSame(-100.0, $rows[$card->id]['balance']);
        $this->assertSame(500.0, $rows[$cash->id]['balance']);
        $this->assertSame(1, $rows[$card->id]['payments']);
        $this->assertSame(1, $rows[$cash->id]['payments']);
        $this->assertEqualsCanonicalizing(
            ['USD withdraw', 'LYD deposit'],
            TreasuryTransaction::query()->get()
                ->map(fn (TreasuryTransaction $tx) => $tx->currency.' '.$tx->type)
                ->all()
        );
    }

    public function test_deposits_and_withdrawals_move_the_treasury_balance(): void
    {
        $treasury = Treasury::factory()->create(['opening_balance' => 0, 'type' => 'bank', 'currency' => 'USD']);

        $this->post("/treasuries/{$treasury->slug}/transactions", [
            'type' => 'deposit',
            'amount' => 500,
            'currency' => 'USD',
            'occurred_at' => now()->toDateString(),
            'note' => 'شحن البطاقة',
        ])->assertRedirect(route('treasuries.index', ['treasury' => $treasury->id]));

        $this->post("/treasuries/{$treasury->slug}/transactions", [
            'type' => 'withdraw',
            'amount' => 200,
            'currency' => 'USD',
            'occurred_at' => now()->toDateString(),
        ])->assertRedirect();

        $treasury = $treasury->fresh();
        $treasury->load('transactions');

        $this->assertSame(2, $treasury->transactions->count());
        $this->assertSame(500.0, $treasury->deposits());
        $this->assertSame(200.0, $treasury->withdrawals());
        $this->assertSame(300.0, $treasury->balance());
        $this->assertSame(300.0, $treasury->balanceUsd());
        $this->assertSame(500.0, $treasury->monthDeposits());
        $this->assertSame(200.0, $treasury->monthWithdrawals());

        $row = app(Ledger::class)->treasuries()->first();

        $this->assertSame('USD', $row['currency']);
        $this->assertSame(300.0, $row['balance_usd']);
        $this->assertSame('active', $row['status']);
    }

    public function test_a_treasury_with_a_negative_balance_reports_its_status(): void
    {
        $treasury = Treasury::factory()->create(['type' => 'cash']);

        TreasuryTransaction::factory()->create([
            'treasury_id' => $treasury->id,
            'type' => 'withdraw',
            'amount' => 100,
            'currency' => 'USD',
        ]);

        $treasury->load('transactions');

        $this->assertSame('negative', $treasury->status);
        $this->assertSame('رصيد سالب', $treasury->status_label);

        $treasury->update(['is_active' => false]);

        $this->assertSame('inactive', $treasury->fresh()->load('transactions')->status);
    }

    public function test_a_treasury_transaction_can_be_deleted(): void
    {
        $treasury = Treasury::factory()->create();
        $tx = TreasuryTransaction::factory()->create(['treasury_id' => $treasury->id]);

        $this->delete("/treasuries/{$treasury->slug}/transactions/{$tx->id}")
            ->assertRedirect(route('treasuries.index', ['treasury' => $treasury->id]));

        $this->assertSame(0, TreasuryTransaction::count());
    }

    public function test_the_treasuries_page_shows_the_charge_and_deduct_form(): void
    {
        $treasury = Treasury::factory()->create(['name' => 'خزينة المصرف', 'type' => 'bank', 'currency' => 'USD']);

        $this->get('/treasuries')
            ->assertOk()
            ->assertSee('حركة الخزينة')
            ->assertSee('شحن')
            ->assertSee('خصم')
            ->assertSee('MasterCard')
            ->assertSee('نشطة')
            ->assertSee('دولار أمريكي (USD)')
            ->assertSee(route('treasuries.transactions.store', $treasury));
    }

    public function test_the_treasuries_page_lists_each_treasury_with_its_currency(): void
    {
        $card = Treasury::factory()->create(['name' => 'خزينة المصرف', 'type' => 'bank', 'currency' => 'USD']);
        $cash = Treasury::factory()->create(['name' => 'خزينة الكاش', 'type' => 'cash', 'currency' => 'LYD']);

        Payment::factory()->create([
            'brand_id' => Brand::factory(),
            'treasury_id' => $card->id,
            'settlement_treasury_id' => $cash->id,
            'amount' => 100,
            'currency' => 'USD',
            'exchange_rate' => 5,
            'label' => 'دفعة أولى',
        ]);

        $this->get('/treasuries')
            ->assertOk()
            ->assertSee('خزينة المصرف')
            ->assertSee('خزينة الكاش')
            ->assertSee('دينار ليبي (LYD)')
            ->assertSee('دفعة صفحة')
            ->assertSee('دفعة أولى');
    }
}
