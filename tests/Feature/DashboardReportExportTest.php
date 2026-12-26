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

class DashboardReportExportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_the_dashboard_shows_brand_and_company_totals(): void
    {
        $brand = Brand::factory()->create(['name' => 'فلافل القدس']);
        AdEntry::factory()->for($brand)->create(['budget' => 100, 'spent' => 80]);
        Payment::factory()->create(['brand_id' => $brand->id, 'amount' => 30]);

        $this->get('/')
            ->assertOk()
            ->assertSee('فلافل القدس')
            ->assertSee('80.00$')
            ->assertSee('30.00$')
            ->assertSee('50.00$');
    }

    public function test_the_dashboard_can_be_filtered_by_date(): void
    {
        $brand = Brand::factory()->create(['name' => 'فرع الزين']);
        AdEntry::factory()->for($brand)->create(['spent' => 10, 'period_from' => '2025-02-01']);
        AdEntry::factory()->for($brand)->create(['spent' => 90, 'period_from' => '2026-02-01']);

        $this->get('/?from=2026-01-01&to=2026-12-31')
            ->assertOk()
            ->assertSee('90.00$')
            ->assertDontSee('10.00$');
    }

    public function test_the_settings_page_updates_the_exchange_rate(): void
    {
        $this->get('/settings')->assertOk()->assertSee('4.85');

        $this->put('/settings', [
            'company_name' => 'وكالة الإعلانات',
            'exchange_rate' => 1450.5,
        ])->assertRedirect(route('settings.edit'));

        $this->assertSame(1450.5, Setting::exchangeRate());
    }

    public function test_the_exchange_rate_must_be_a_positive_number(): void
    {
        $this->put('/settings', ['company_name' => 'وكالة', 'exchange_rate' => 0])
            ->assertSessionHasErrors('exchange_rate');
    }

    public function test_the_monthly_report_renders_every_month(): void
    {
        $brand = Brand::factory()->create(['name' => 'KIKO MILANO']);
        AdEntry::factory()->for($brand)->create(['spent' => 331.75, 'period_from' => '2025-11-15']);

        $this->get('/reports?year=2025')
            ->assertOk()
            ->assertSee('KIKO MILANO')
            ->assertSee('ديسمبر')
            ->assertSee('331.75$');
    }

    public function test_entries_can_be_exported_as_csv(): void
    {
        $brand = Brand::factory()->create(['name' => 'TUNA SANDWICH']);
        AdEntry::factory()->for($brand)->create(['title' => 'رابط إعلان', 'spent' => 100]);

        $response = $this->get('/export/entries');

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $csv = $response->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString('TUNA SANDWICH', $csv);
        $this->assertStringContainsString('100.00', $csv);
    }

    public function test_payments_can_be_exported_as_csv(): void
    {
        Payment::factory()->create(['label' => 'دفعة أولى', 'amount' => 500]);

        $response = $this->get('/export/payments');

        $response->assertOk();

        $csv = $response->streamedContent();

        $this->assertStringContainsString('دفعة أولى', $csv);
        $this->assertStringContainsString('500.00', $csv);
    }

    public function test_the_entries_export_no_longer_contains_rate_or_dinar_columns(): void
    {
        $brand = Brand::factory()->create(['name' => 'عطور الوادي']);
        AdEntry::factory()->for($brand)->create(['title' => 'إعلان', 'spent' => 100, 'exchange_rate' => 5]);

        $csv = $this->get('/export/entries')->assertOk()->streamedContent();

        $this->assertStringNotContainsString('سعر الصرف', $csv);
        $this->assertStringNotContainsString('القيمة بالدينار', $csv);
    }

    public function test_the_payments_export_no_longer_contains_rate_or_dinar_columns(): void
    {
        Payment::factory()->create(['amount' => 100, 'exchange_rate' => 5]);

        $csv = $this->get('/export/payments')->assertOk()->streamedContent();

        $this->assertStringNotContainsString('سعر الصرف', $csv);
        $this->assertStringNotContainsString('بالدينار', $csv);
        $this->assertStringContainsString('100.00', $csv);
    }

    public function test_the_page_report_can_be_exported_as_excel_without_rate_or_dinars(): void
    {
        $brand = Brand::factory()->create(['name' => 'فلافل القدس']);
        AdEntry::factory()->for($brand)->create(['title' => 'إعلان القدس', 'spent' => 49.95, 'exchange_rate' => 5]);

        $response = $this->get('/export/report?brand='.$brand->id.'&year=2026');

        $response->assertOk();
        $response->assertHeader('content-type', 'application/vnd.ms-excel; charset=UTF-8');
        $this->assertStringContainsString('.xls', (string) $response->headers->get('content-disposition'));

        $html = $response->getContent();

        $this->assertStringContainsString('فلافل القدس', $html);
        $this->assertStringContainsString('49.95', $html);
        $this->assertStringNotContainsString('سعر الصرف', $html);
        $this->assertStringNotContainsString('القيمة بالدينار', $html);
        $this->assertStringNotContainsString('بالدينار', $html);
    }

    public function test_the_printed_report_hides_the_rate_and_dinar_columns(): void
    {
        $brand = Brand::factory()->create(['name' => 'KIKO MILANO']);
        AdEntry::factory()->for($brand)->create(['spent' => 10, 'exchange_rate' => 5]);

        $this->get('/reports?year=2026&brand='.$brand->id)
            ->assertOk()
            ->assertSee('col-rate', false)
            ->assertSee('col-lyd', false)
            ->assertSee('تصدير Excel');
    }

    public function test_the_dashboard_shows_the_two_treasury_cards_with_status_and_actions(): void
    {
        $bank = Treasury::factory()->create(['name' => 'خزينة المصرف', 'type' => 'bank']);
        Treasury::factory()->create(['name' => 'خزينة الكاش', 'type' => 'cash']);

        TreasuryTransaction::factory()->create([
            'treasury_id' => $bank->id,
            'type' => 'deposit',
            'amount' => 300,
            'currency' => 'USD',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('MasterCard')
            ->assertSee('خزينة المصرف')
            ->assertSee('خزينة الكاش')
            ->assertSee('نشطة')
            ->assertSee('مشحون هذا الشهر')
            ->assertSee('مخصوم هذا الشهر')
            ->assertSee('300.00$');
    }
}
