<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\SimStatus;
use App\Models\Category;
use App\Models\Sim;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CheckoutControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_valid_cod_checkout_creates_order_items_and_reserves_sim(): void
    {
        $category = Category::factory()->create(['name' => 'SIM số đẹp']);
        $warehouse = Warehouse::factory()->create();
        $sim = Sim::factory()->for($category)->for($warehouse)->create(['price' => 1200000]);

        $response = $this->withSession(['cart.sim_ids' => [$sim->id]])->post(route('checkout.store'), [
            'customer_name' => 'Nguyễn Văn An',
            'customer_email' => 'an@example.com',
            'customer_phone' => '0987654321',
            'province' => 'TP. Hồ Chí Minh',
            'district' => 'Quận 1',
            'ward' => 'Phường Bến Nghé',
            'address_line' => '123 Nguyễn Huệ',
            'payment_method' => 'cod',
            'terms' => '1',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'customer_email' => 'an@example.com',
            'status' => OrderStatus::Pending->value,
            'payment_status' => PaymentStatus::Pending->value,
            'total' => 1200000,
        ]);
        $this->assertDatabaseHas('order_items', ['sim_id' => $sim->id, 'phone_number' => $sim->phone_number]);
        $this->assertDatabaseHas('sims', ['id' => $sim->id, 'status' => SimStatus::Reserved->value]);
        $this->assertSame([], session('cart.sim_ids', []));
    }

    public function test_checkout_rejects_invalid_contact_information(): void
    {
        $response = $this->withSession(['cart.sim_ids' => [999]])->post(route('checkout.store'), []);

        $response->assertInvalid(['customer_name', 'customer_email', 'customer_phone', 'province', 'district', 'ward', 'address_line', 'payment_method', 'terms']);
        $this->assertDatabaseCount('orders', 0);
    }
}
