<?php

namespace Tests\Feature\Admin;

use App\Enums\SimStatus;
use App\Models\Category;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SimControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_unauthenticated_user_is_redirected_from_admin_inventory(): void
    {
        $this->get(route('admin.sims.index'))->assertRedirect(route('login'));
    }

    public function test_customer_is_forbidden_from_admin_inventory(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)->get(route('admin.sims.index'))->assertForbidden();
    }

    public function test_admin_can_create_valid_viettel_sim(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();
        $warehouse = Warehouse::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.sims.store'), [
            'category_id' => $category->id,
            'warehouse_id' => $warehouse->id,
            'sku' => 'VT-0988886868',
            'phone_number' => '0988886868',
            'sim_type' => 'prepaid',
            'number_patterns' => ['Lộc phát'],
            'voice_minutes' => 100,
            'sms_allowance' => 50,
            'commitment_months' => 0,
            'monthly_fee' => 120000,
            'cost_price' => 700000,
            'price' => 1000000,
            'original_price' => 1200000,
            'status' => SimStatus::Available->value,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.sims.index'));
        $this->assertDatabaseHas('sims', ['phone_number' => '0988886868', 'prefix' => '098', 'price' => 1000000]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'created', 'user_id' => $admin->id]);
    }
}
