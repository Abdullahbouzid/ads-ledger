<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
        Brand::factory()->create(['name' => 'فلافل القدس']);
    }

    public function test_the_dashboard_is_arabic_rtl_by_default(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('لوحة المتابعة');
    }

    public function test_the_locale_can_be_switched_to_english(): void
    {
        $this->get('/locale/en')->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertSee('dir="ltr"', false)
            ->assertSee('Dashboard')
            ->assertSee('Total spend');
    }

    public function test_switching_back_to_arabic_restores_rtl(): void
    {
        $this->get('/locale/en');
        $this->get('/locale/ar');

        $this->get('/')->assertSee('dir="rtl"', false);
    }

    public function test_unknown_locales_are_rejected(): void
    {
        $this->get('/locale/de')->assertNotFound();
    }
}
