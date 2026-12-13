<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\Treasury;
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
        $this->assertSame('khzyn-almsrf', $treasury->slug);
        $this->assertSame(100.0, (float) $treasury->opening_balance);

        $this->put("/treasuries/{$treasury->slug}", [
            'name' => 'خزينة الكاش',
            'type' => 'cash',
            'opening_balance' => 0,
        ])->assertRedirect(route('treasuries.index'));

        $this->assertSame('cash', $treasury->fresh()->type);
    }

    public function test_the_type_must_be_supported(): void
    {
        $this->post('/treasuries', ['name' => 'خزينة', 'type' => 'crypto'])
            ->assertSessionHasErrors('type');
    }

    public function test_a_treasury_collects_payments_in_dinars(): void
    {
        $treasury = Treasury::factory()->create(['opening_balance' => 10]);

        Payment::factory()->create(['treasury_id' => $treasury->id, 'amount' => 100, 'currency' => 'USD', 'exchange_rate' => 5]);
        Payment::factory()->create(['treasury_id' => $treasury->id, 'amount' => 50, 'currency' => 'LYD', 'exchange_rate' => 5]);

        $row = app(Ledger::class)->treasuries()->first();

        $this->assertSame(2, $row['payments']);
        $this->assertSame(110.0, $row['usd']);
        $this->assertSame(550.0, $row['lyd']);
        $this->assertSame(560.0, $row['balance']);
    }

    public function test_the_treasuries_page_lists_each_treasury(): void
    {
        Treasury::factory()->create(['name' => 'خزينة المصرف', 'type' => 'bank']);
        Treasury::factory()->create(['name' => 'خزينة الكاش', 'type' => 'cash']);

        $this->get('/treasuries')
            ->assertOk()
            ->assertSee('خزينة المصرف')
            ->assertSee('خزينة الكاش');
    }
}
