<?php

namespace Tests\Feature;

use App\Enums\SimStatus;
use App\Models\Category;
use App\Models\Sim;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CatalogControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_catalog_returns_only_available_active_sims_matching_search(): void
    {
        $category = Category::factory()->create();
        $warehouse = Warehouse::factory()->create();
        $available = Sim::factory()->for($category)->for($warehouse)->create(['phone_number' => '0988886868', 'sku' => 'VT-0988886868']);
        $sold = Sim::factory()->for($category)->for($warehouse)->create(['phone_number' => '0977777979', 'sku' => 'VT-0977777979', 'status' => SimStatus::Sold]);

        $response = $this->get(route('catalog.index', ['q' => '6868']));

        $response->assertOk();
        $response->assertSee($available->formattedPhoneNumber());
        $response->assertDontSee($sold->formattedPhoneNumber());
    }

    public function test_catalog_escapes_user_controlled_category_name(): void
    {
        $category = Category::factory()->create(['name' => '<script>alert(1)</script>']);
        $warehouse = Warehouse::factory()->create();
        Sim::factory()->for($category)->for($warehouse)->create();

        $response = $this->get(route('catalog.index'));

        $response->assertOk();
        $response->assertSee('&lt;script&gt;', false);
        $response->assertDontSee('<script>alert(1)</script>', false);
    }
}
