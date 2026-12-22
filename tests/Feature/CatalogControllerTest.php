<?php

namespace Tests\Feature;

use App\Enums\SimStatus;
use App\Enums\SimType;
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

    public function test_catalog_can_filter_physical_sims_and_esims_separately(): void
    {
        $physical = Sim::factory()->create(['phone_number' => '0988886868', 'sim_type' => SimType::Prepaid]);
        $esim = Sim::factory()->create(['phone_number' => '0977777979', 'sim_type' => SimType::Esim]);

        $this->get(route('catalog.index', ['format' => 'physical']))
            ->assertOk()
            ->assertSee($physical->formattedPhoneNumber())
            ->assertDontSee($esim->formattedPhoneNumber());

        $this->get(route('catalog.index', ['format' => 'esim']))
            ->assertOk()
            ->assertSee($esim->formattedPhoneNumber())
            ->assertDontSee($physical->formattedPhoneNumber());
    }

    public function test_detail_expert_buttons_open_chat_instead_of_support_page(): void
    {
        $sim = Sim::factory()->create();

        $this->get(route('catalog.show', $sim))
            ->assertOk()
            ->assertSee('data-open-chat', false)
            ->assertDontSee('href="'.route('support.create').'"', false);
    }
}
