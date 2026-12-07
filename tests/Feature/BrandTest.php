<?php

namespace Tests\Feature;

use App\Models\AdEntry;
use App\Models\Brand;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BrandTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_the_brands_page_lists_brands(): void
    {
        Brand::factory()->create(['name' => 'فلافل القدس']);

        $this->get('/brands')->assertOk()->assertSee('فلافل القدس');
    }

    public function test_a_brand_can_be_created_with_a_generated_slug(): void
    {
        $response = $this->post('/brands', [
            'name' => 'فلافل القدس',
            'color' => '#f39200',
            'sort_order' => 3,
            'is_active' => '1',
        ]);

        $brand = Brand::firstWhere('name', 'فلافل القدس');

        $this->assertNotNull($brand);
        $this->assertNotEmpty($brand->slug);
        $this->assertTrue($brand->is_active);
        $this->assertSame(3, $brand->sort_order);
        $response->assertRedirect(route('brands.show', $brand));
    }

    public function test_the_name_and_colour_are_required(): void
    {
        $this->post('/brands', ['color' => 'blue'])
            ->assertSessionHasErrors(['name', 'color']);

        $this->assertSame(0, Brand::count());
    }

    public function test_a_brand_can_be_updated(): void
    {
        $brand = Brand::factory()->create(['name' => 'قديم']);

        $this->put("/brands/{$brand->slug}", [
            'name' => 'جديد',
            'color' => '#123456',
            'is_active' => '1',
        ])->assertRedirect(route('brands.show', $brand));

        $this->assertSame('جديد', $brand->fresh()->name);
        $this->assertSame('#123456', $brand->fresh()->color);
    }

    public function test_deleting_a_brand_removes_its_entries_and_payments(): void
    {
        $brand = Brand::factory()->create();
        AdEntry::factory()->for($brand)->create();

        $this->delete("/brands/{$brand->slug}")->assertRedirect(route('brands.index'));

        $this->assertSame(0, Brand::count());
        $this->assertSame(0, AdEntry::count());
    }

    public function test_the_brand_page_shows_its_totals(): void
    {
        $brand = Brand::factory()->create(['name' => 'فرع الزين']);
        AdEntry::factory()->for($brand)->create(['budget' => 100, 'spent' => 80]);

        $this->get("/brands/{$brand->slug}")
            ->assertOk()
            ->assertSee('فرع الزين')
            ->assertSee('80.00$');
    }
}
