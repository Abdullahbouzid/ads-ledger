<?php

namespace Tests\Feature;

use App\Models\AdEntry;
use App\Models\Brand;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\Treasury;
use App\Models\TreasuryTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_a_usd_payment_can_be_recorded_with_a_treasury(): void
    {
        $brand = Brand::factory()->create();
        $card = Treasury::factory()->create(['name' => 'خزينة المصرف', 'type' => 'bank', 'currency' => 'USD']);
        $cash = Treasury::factory()->create(['name' => 'خزينة الكاش', 'type' => 'cash', 'currency' => 'LYD']);

        $this->post('/payments', [
            'brand_id' => $brand->id,
            'treasury_id' => $card->id,
            'settlement_treasury_id' => $cash->id,
            'label' => 'دفعة أولى',
            'amount' => 500,
            'currency' => 'usd',
            'exchange_rate' => 4.85,
            'paid_at' => '2026-09-01',
        ])->assertRedirect(route('payments.index'));

        $payment = Payment::sole();

        $this->assertSame('USD', $payment->currency);
        $this->assertSame(500.0, (float) $payment->amount);
        $this->assertSame($brand->id, $payment->brand_id);
        $this->assertSame($card->id, $payment->treasury_id);
        $this->assertSame($cash->id, $payment->settlement_treasury_id);
        $this->assertSame(500.0, $payment->usdAmount());
        $this->assertSame(2425.0, $payment->lydAmount());
    }

    public function test_a_payment_charges_the_card_and_fills_the_cash_box(): void
    {
        $brand = Brand::factory()->create();
        $card = Treasury::factory()->create(['type' => 'bank', 'currency' => 'USD']);
        $cash = Treasury::factory()->create(['type' => 'cash', 'currency' => 'LYD']);

        Payment::create([
            'brand_id' => $brand->id,
            'treasury_id' => $card->id,
            'settlement_treasury_id' => $cash->id,
            'label' => 'دفعة أولى',
            'amount' => 200,
            'currency' => 'USD',
            'exchange_rate' => 5,
            'paid_at' => '2026-10-01',
        ]);

        $card->refresh()->load('transactions');
        $cash->refresh()->load('transactions');

        $cardTx = $card->transactions->sole();
        $cashTx = $cash->transactions->sole();

        $this->assertSame('withdraw', $cardTx->type);
        $this->assertSame(200.0, (float) $cardTx->amount);
        $this->assertSame('USD', $cardTx->currency);
        $this->assertTrue($cardTx->is_from_payment);

        $this->assertSame('deposit', $cashTx->type);
        $this->assertSame(1000.0, (float) $cashTx->amount);
        $this->assertSame('LYD', $cashTx->currency);

        $this->assertSame(-200.0, $card->balance());
        $this->assertSame(1000.0, $cash->balance());
    }

    public function test_a_payment_requires_a_page(): void
    {
        $this->post('/payments', [
            'label' => 'دفعة ثانية',
            'amount' => 100,
            'paid_at' => '2026-10-01',
        ])->assertSessionHasErrors('brand_id');

        $this->assertSame(0, Payment::count());
    }

    public function test_payments_are_always_stored_in_dollars(): void
    {
        $brand = Brand::factory()->create();

        $this->post('/payments', [
            'brand_id' => $brand->id,
            'label' => 'دفعة',
            'amount' => 100,
            'currency' => 'EUR',
            'exchange_rate' => 4.85,
            'paid_at' => '2026-10-01',
        ])->assertRedirect(route('payments.index'));

        $this->assertSame('USD', Payment::sole()->currency);
    }

    public function test_a_payment_without_a_rate_uses_the_default_rate(): void
    {
        Setting::put('exchange_rate', '4.85');
        $brand = Brand::factory()->create();

        $this->post('/payments', [
            'brand_id' => $brand->id,
            'label' => 'دفعة',
            'amount' => 100,
            'currency' => 'USD',
            'paid_at' => '2026-10-01',
        ])->assertRedirect(route('payments.index'));

        $payment = Payment::sole();

        $this->assertSame(100.0, $payment->usdAmount());
        $this->assertSame(485.0, $payment->lydAmount());
    }

    public function test_the_payment_form_shows_the_page_remaining_rate_and_dinar_value(): void
    {
        $brand = Brand::factory()->create(['name' => 'فلافل القدس']);
        Treasury::factory()->create(['name' => 'خزينة المصرف', 'type' => 'bank', 'currency' => 'USD']);
        Treasury::factory()->create(['name' => 'خزينة الكاش', 'type' => 'cash', 'currency' => 'LYD']);

        $this->get('/payments/create')
            ->assertOk()
            ->assertSee('سعر الصرف')
            ->assertSee('القيمة بالدينار')
            ->assertSee('المتبقي على الصفحة')
            ->assertSee('بطاقة الدفع (خزينة الدولار)')
            ->assertSee('خزينة الدينار (الكاش)')
            ->assertSee('فلافل القدس');

        Payment::factory()->create(['brand_id' => $brand->id, 'amount' => 100, 'label' => 'دفعة سابقة']);

        $this->get('/payments')
            ->assertOk()
            ->assertSee('القيمة بالدينار')
            ->assertSee('دفعة سابقة');
    }

    public function test_a_payment_can_be_updated_and_deleted(): void
    {
        $brand = Brand::factory()->create();
        $card = Treasury::factory()->create(['type' => 'bank', 'currency' => 'USD']);
        $payment = Payment::factory()->create([
            'brand_id' => $brand->id,
            'treasury_id' => $card->id,
            'amount' => 100,
            'exchange_rate' => 5,
        ]);

        $this->put("/payments/{$payment->id}", [
            'brand_id' => $brand->id,
            'treasury_id' => $card->id,
            'label' => 'دفعة معدلة',
            'amount' => 250,
            'currency' => 'USD',
            'exchange_rate' => 6,
            'paid_at' => '2026-11-01',
        ])->assertRedirect(route('payments.index'));

        $this->assertSame(250.0, (float) $payment->fresh()->amount);
        $this->assertSame(1500.0, $payment->fresh()->lydAmount());

        $card->refresh()->load('transactions');
        $this->assertSame(250.0, (float) $card->transactions->sole()->amount);

        $this->delete("/payments/{$payment->id}")->assertRedirect(route('payments.index'));

        $this->assertSame(0, Payment::count());
        $this->assertSame(0, TreasuryTransaction::count());
    }

    public function test_a_payment_movement_cannot_be_deleted_from_the_treasury_page(): void
    {
        $brand = Brand::factory()->create();
        $card = Treasury::factory()->create(['type' => 'bank', 'currency' => 'USD']);

        Payment::factory()->create([
            'brand_id' => $brand->id,
            'treasury_id' => $card->id,
            'amount' => 100,
            'exchange_rate' => 5,
        ]);

        $card->refresh()->load('transactions');
        $tx = $card->transactions->sole();

        $this->delete("/treasuries/{$card->slug}/transactions/{$tx->id}")->assertForbidden();
        $this->assertSame(1, TreasuryTransaction::count());
    }

    public function test_the_edit_form_previews_totals_without_the_payment_being_edited(): void
    {
        $brand = Brand::factory()->create(['name' => 'فلافل القدس']);
        AdEntry::factory()->create(['brand_id' => $brand->id, 'spent' => 1000]);
        $payment = Payment::factory()->create([
            'brand_id' => $brand->id,
            'amount' => 200,
            'exchange_rate' => 5,
        ]);

        $this->get("/payments/{$payment->id}/edit")
            ->assertOk()
            ->assertSee('متبقي 1,000.00$');
    }

    public function test_the_payments_page_shows_the_paid_total(): void
    {
        Payment::factory()->create(['amount' => 500, 'label' => 'دفعة أولى']);

        $this->get('/payments')
            ->assertOk()
            ->assertSee('دفعة أولى')
            ->assertSee('500.00$');
    }
}
