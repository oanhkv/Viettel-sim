<?php

namespace Tests\Feature\Api\V1;

use App\Enums\SimStatus;
use App\Models\Category;
use App\Models\Sim;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SimControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_api_returns_only_available_sims_with_stable_resource_shape(): void
    {
        $category = Category::factory()->create(['name' => 'SIM số đẹp']);
        $warehouse = Warehouse::factory()->create();
        $available = Sim::factory()->for($category)->for($warehouse)->create(['phone_number' => '0988886868', 'sku' => 'VT-0988886868']);
        Sim::factory()->for($category)->for($warehouse)->create(['status' => SimStatus::Sold]);

        $response = $this->getJson(route('api.v1.sims.index'));

        $response->assertOk();
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.id', $available->id);
        $response->assertJsonStructure(['data' => [['id', 'sku', 'phone_number', 'formatted_phone_number', 'sim_type', 'package', 'price', 'status', 'category', 'warehouse']], 'links', 'meta']);
    }

    public function test_api_sort_allowlist_ignores_injected_column_name(): void
    {
        $category = Category::factory()->create();
        $warehouse = Warehouse::factory()->create();
        Sim::factory()->for($category)->for($warehouse)->create();

        $response = $this->getJson(route('api.v1.sims.index', ['sort' => 'price desc; drop table sims']));

        $response->assertOk();
        $this->assertDatabaseCount('sims', 1);
    }
}
