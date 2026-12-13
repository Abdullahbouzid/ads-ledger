<?php

namespace Tests\Feature;

use App\Models\AdEntry;
use App\Models\Brand;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdEntryTest extends TestCase
{
    use RefreshDatabase;

    private Brand $brand;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
        $this->brand = Brand::factory()->create();
    }

    public function test_an_entry_can_be_created(): void
    {
        $response = $this->post('/entries', [
            'brand_id' => $this->brand->id,
            'title' => 'اعلان ممول للصفحة',
            'budget' => 50,
            'spent' => 49.95,
            'exchange_rate' => 4.85,
            'status' => AdEntry::STATUS_COMPLETED,
            'period_from' => '2025-08-11',
            'period_to' => '2025-08-21',
        ]);

        $entry = AdEntry::sole();

        $this->assertSame(50.0, (float) $entry->budget);
        $this->assertSame(49.95, (float) $entry->spent);
        $this->assertSame(4.85, (float) $entry->exchange_rate);
        $this->assertSame(AdEntry::STATUS_COMPLETED, $entry->status);
        $this->assertSame('2025-08-11', $entry->period_from->toDateString());
        $this->assertSame(242.26, $entry->spentLyd());
        $response->assertRedirect(route('brands.show', $this->brand));
    }

    public function test_the_exchange_rate_is_required_and_can_hold_decimals(): void
    {
        $this->post('/entries', [
            'brand_id' => $this->brand->id,
            'title' => 'اعلان',
            'budget' => 10,
            'spent' => 10,
            'exchange_rate' => 6.375,
        ])->assertSessionHasNoErrors();

        $this->assertSame(6.375, (float) AdEntry::sole()->exchange_rate);
        $this->assertSame(63.75, AdEntry::sole()->spentLyd());

        $this->post('/entries', [
            'brand_id' => $this->brand->id,
            'title' => 'بدون سعر',
            'budget' => 10,
            'spent' => 10,
        ])->assertSessionHasErrors('exchange_rate');
    }

    public function test_the_url_is_normalised_to_https(): void
    {
        $this->post('/entries', [
            'brand_id' => $this->brand->id,
            'url' => 'facebook.com/reel/12345',
            'budget' => 10,
            'spent' => 10,
            'exchange_rate' => 4.85,
        ])->assertSessionHasNoErrors();

        $this->assertSame('https://facebook.com/reel/12345', AdEntry::sole()->url);
    }

    public function test_an_entry_requires_a_title_or_a_url(): void
    {
        $this->post('/entries', [
            'brand_id' => $this->brand->id,
            'budget' => 10,
            'spent' => 10,
            'exchange_rate' => 4.85,
        ])->assertSessionHasErrors('title');
    }

    public function test_the_period_end_must_not_precede_the_start(): void
    {
        $this->post('/entries', [
            'brand_id' => $this->brand->id,
            'title' => 'اعلان',
            'budget' => 10,
            'spent' => 10,
            'exchange_rate' => 4.85,
            'period_from' => '2025-09-10',
            'period_to' => '2025-09-01',
        ])->assertSessionHasErrors('period_to');
    }

    public function test_the_status_must_be_known(): void
    {
        $this->post('/entries', [
            'brand_id' => $this->brand->id,
            'title' => 'اعلان',
            'budget' => 10,
            'spent' => 10,
            'exchange_rate' => 4.85,
            'status' => 'archived',
        ])->assertSessionHasErrors('status');
    }

    public function test_an_entry_can_be_updated_and_deleted(): void
    {
        $entry = AdEntry::factory()->for($this->brand)->create(['spent' => 10]);

        $this->put("/entries/{$entry->id}", [
            'brand_id' => $this->brand->id,
            'title' => 'محدث',
            'budget' => 30,
            'spent' => 25,
            'exchange_rate' => 5,
            'status' => AdEntry::STATUS_PAUSED,
        ])->assertRedirect(route('brands.show', $this->brand));

        $entry->refresh();

        $this->assertSame(25.0, (float) $entry->spent);
        $this->assertSame(125.0, $entry->spentLyd());
        $this->assertSame(AdEntry::STATUS_PAUSED, $entry->status);

        $this->delete("/entries/{$entry->id}")->assertRedirect(route('brands.show', $this->brand));

        $this->assertSame(0, AdEntry::count());
    }

    public function test_the_entries_page_can_be_filtered(): void
    {
        AdEntry::factory()->for($this->brand)->create(['title' => 'حملة العطور']);
        AdEntry::factory()->for(Brand::factory()->create(['name' => 'صفحة أخرى']))->create(['title' => 'حملة أخرى']);

        $this->get('/entries?q='.urlencode('العطور'))
            ->assertOk()
            ->assertSee('حملة العطور')
            ->assertDontSee('حملة أخرى');
    }

    public function test_the_entries_page_can_be_filtered_by_status(): void
    {
        AdEntry::factory()->for($this->brand)->create(['title' => 'حملة نشطة', 'status' => AdEntry::STATUS_ACTIVE]);
        AdEntry::factory()->for($this->brand)->create(['title' => 'حملة منتهية', 'status' => AdEntry::STATUS_COMPLETED]);

        $this->get('/entries?status='.AdEntry::STATUS_ACTIVE)
            ->assertOk()
            ->assertSee('حملة نشطة')
            ->assertDontSee('حملة منتهية');
    }
}
