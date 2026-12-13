<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Payment;
use App\Models\Treasury;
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
        $treasury = Treasury::factory()->create(['name' => 'خزينة المصرف', 'type' => 'bank']);

        $this->post('/payments', [
            'brand_id' => $brand->id,
            'treasury_id' => $treasury->id,
            'label' => 'دفعة أولى',
            'amount' => 500,
            'currency' => 'usd',
            'exchange_rate' => 4.85,
            'paid_at' => '2026-09-01',
        ])->assertRedirect(route('payments.index'));

        $payment = Payment::sole();

        $this->assertSame('USD', $payment->currency);
        $this->assertSame(500.0, (float) $payment->amount);
        $this->assertSame($treasury->id, $payment->treasury_id);
        $this->assertSame(500.0, $payment->usdAmount());
        $this->assertSame(2425.0, $payment->lydAmount());
    }

    public function test_a_lyd_payment_is_kept_in_dinars(): void
    {
        $this->post('/payments', [
            'label' => 'دفعة ثانية',
            'amount' => 2425,
            'currency' => 'LYD',
            'exchange_rate' => 4.85,
            'paid_at' => '2026-10-01',
        ])->assertSessionHasNoErrors();

        $payment = Payment::sole();

        $this->assertNull($payment->brand_id);
        $this->assertSame(2425.0, $payment->lydAmount());
        $this->assertSame(500.0, $payment->usdAmount());
    }

    public function test_the_currency_must_be_supported(): void
    {
        $this->post('/payments', [
            'label' => 'دفعة',
            'amount' => 100,
            'currency' => 'EUR',
            'exchange_rate' => 4.85,
            'paid_at' => '2026-10-01',
        ])->assertSessionHasErrors('currency');
    }

    public function test_the_exchange_rate_is_required(): void
    {
        $this->post('/payments', [
            'label' => 'دفعة',
            'amount' => 100,
            'currency' => 'USD',
            'paid_at' => '2026-10-01',
        ])->assertSessionHasErrors('exchange_rate');
    }

    public function test_a_payment_can_be_updated_and_deleted(): void
    {
        $payment = Payment::factory()->create(['amount' => 100]);

        $this->put("/payments/{$payment->id}", [
            'label' => 'دفعة معدلة',
            'amount' => 250,
            'currency' => 'USD',
            'exchange_rate' => 6,
            'paid_at' => '2026-11-01',
        ])->assertRedirect(route('payments.index'));

        $this->assertSame(250.0, (float) $payment->fresh()->amount);
        $this->assertSame(1500.0, $payment->fresh()->lydAmount());

        $this->delete("/payments/{$payment->id}")->assertRedirect(route('payments.index'));

        $this->assertSame(0, Payment::count());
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
