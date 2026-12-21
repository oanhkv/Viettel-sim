<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Sim;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_home_page_renders_featured_sim_inventory(): void
    {
        $category = Category::factory()->create();
        $warehouse = Warehouse::factory()->create();
        $sim = Sim::factory()->for($category)->for($warehouse)->create(['is_featured' => true, 'phone_number' => '0988886868', 'sku' => 'VT-0988886868']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee($sim->formattedPhoneNumber());
    }
}
