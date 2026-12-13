<?php

namespace Tests\Feature;

use App\Models\AdEntry;
use App\Models\Brand;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportFilterTest extends TestCase
{
    use RefreshDatabase;

    private Brand $kiko;

    private Brand $tuna;

    protected function setUp(): void
    {
        parent::setUp();

        Setting::put('exchange_rate', 4.85);

        $this->actingAs(User::factory()->create());

        $this->kiko = Brand::create(['name' => 'KIKO MILANO', 'color' => '#e4007c', 'sort_order' => 1]);
        $this->tuna = Brand::create(['name' => 'TUNA SANDWICH', 'color' => '#3b5b8c', 'sort_order' => 2]);

        AdEntry::create([
            'brand_id' => $this->kiko->id,
            'title' => 'اعلان مجمل للصفحة',
            'url' => 'https://facebook.com/reel/kiko-1',
            'budget' => 100,
            'spent' => 81.75,
            'exchange_rate' => 5.5,
            'period_from' => '2025-11-11',
            'period_to' => '2025-11-21',
            'status' => 'completed',
        ]);

        AdEntry::create([
            'brand_id' => $this->tuna->id,
            'title' => 'رابط إعلان تونة',
            'url' => 'https://facebook.com/reel/tuna-1',
            'budget' => 50,
            'spent' => 50,
            'exchange_rate' => 4.85,
            'period_from' => '2025-12-24',
            'period_to' => '2025-12-29',
            'status' => 'active',
        ]);

        AdEntry::create([
            'brand_id' => $this->tuna->id,
            'title' => 'اعلان خارج الفترة',
            'url' => 'https://facebook.com/reel/tuna-old',
            'budget' => 30,
            'spent' => 30,
            'exchange_rate' => 4.85,
            'period_from' => '2024-03-01',
            'period_to' => '2024-03-05',
            'status' => 'completed',
        ]);
    }

    public function test_the_report_can_be_filtered_by_a_single_page(): void
    {
        $response = $this->get('/reports?year=2025&brand='.$this->kiko->id);

        $response->assertOk()
            ->assertSee('KIKO MILANO')
            ->assertSee('تقرير تفصيلي')
            ->assertSee('اعلان مجمل للصفحة')
            ->assertSee('facebook.com/reel/kiko-1')
            ->assertDontSee('رابط إعلان تونة');
    }

    public function test_the_page_report_shows_lyd_and_marks_the_rate_column_for_print(): void
    {
        $response = $this->get('/reports?year=2025&brand='.$this->kiko->id);

        $response->assertOk()
            ->assertSee('449.63')
            ->assertSee('col-rate', false)
            ->assertSee('القيمة بالدينار');
    }

    public function test_the_report_can_be_filtered_by_date_range(): void
    {
        $response = $this->get('/reports?brand='.$this->tuna->id.'&from=2025-12-01&to=2025-12-31');

        $response->assertOk()
            ->assertSee('رابط إعلان تونة')
            ->assertDontSee('اعلان خارج الفترة')
            ->assertSee('50.00');
    }

    public function test_all_pages_report_lists_every_brand_without_the_detail_table(): void
    {
        $response = $this->get('/reports?year=2025');

        $response->assertOk()
            ->assertSee('KIKO MILANO')
            ->assertSee('TUNA SANDWICH')
            ->assertDontSee('إجمالي المعروض');
    }

    public function test_the_monthly_totals_follow_the_selected_page(): void
    {
        $response = $this->get('/reports?year=2025&brand='.$this->kiko->id);

        $response->assertOk()
            ->assertSee('81.75')
            ->assertDontSee('1,050.00');
    }
}
