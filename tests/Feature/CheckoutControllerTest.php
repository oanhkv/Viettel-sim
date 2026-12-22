<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\SimStatus;
use App\Enums\SimType;
use App\Models\Address;
use App\Models\Category;
use App\Models\Order;
use App\Models\Sim;
use App\Models\User;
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
            'physical_sim_confirmation' => '1',
            'identity_verification_consent' => '1',
            'terms' => '1',
        ]);

        $response->assertSessionHasNoErrors();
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

        $response->assertInvalid(['customer_name', 'customer_email', 'customer_phone', 'province', 'district', 'ward', 'address_line', 'physical_sim_confirmation', 'identity_verification_consent', 'payment_method', 'terms']);
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_authenticated_checkout_prefills_profile_and_default_address(): void
    {
        $user = User::factory()->create([
            'name' => 'Nguyễn Khánh Hằng',
            'email' => 'hang@example.com',
            'phone' => '0961000010',
        ]);
        Address::factory()->for($user)->create([
            'recipient_name' => 'Nguyễn Khánh Hằng',
            'phone' => '0961000010',
            'province' => 'Hà Nội',
            'district' => 'Ba Đình',
            'ward' => 'Điện Biên',
            'address_line' => '18 Kim Mã',
            'is_default' => true,
        ]);
        $sim = Sim::factory()->create();

        $response = $this->actingAs($user)
            ->withSession(['cart.sim_ids' => [$sim->id]])
            ->get(route('checkout.create'));

        $response->assertOk()
            ->assertSee('Thông tin mặc định')
            ->assertSee('Nguyễn Khánh Hằng')
            ->assertSee('18 Kim Mã')
            ->assertSee('Thay đổi thông tin');
    }

    public function test_esim_checkout_does_not_require_postal_address_and_has_no_shipping_fee(): void
    {
        $sim = Sim::factory()->create([
            'sim_type' => SimType::Esim,
            'price' => 350000,
        ]);

        $response = $this->withSession(['cart.sim_ids' => [$sim->id]])->post(route('checkout.store'), [
            'customer_name' => 'Nguyễn Văn An',
            'customer_email' => 'an@example.com',
            'customer_phone' => '0987654321',
            'delivery_email' => 'esim@example.com',
            'device_model' => 'iPhone 15 Pro',
            'esim_compatible' => '1',
            'activation_consent' => '1',
            'identity_verification_consent' => '1',
            'payment_method' => 'vnpay',
            'terms' => '1',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'customer_email' => 'an@example.com',
            'fulfillment_type' => 'esim',
            'delivery_email' => 'esim@example.com',
            'device_model' => 'iPhone 15 Pro',
            'shipping_fee' => 0,
            'total' => 350000,
        ]);
        $this->assertDatabaseHas('order_items', [
            'sim_id' => $sim->id,
            'sim_type' => SimType::Esim->value,
            'fulfillment_type' => 'esim',
        ]);
    }

    public function test_esim_checkout_requires_compatibility_confirmation_and_online_payment(): void
    {
        $sim = Sim::factory()->create(['sim_type' => SimType::Esim]);

        $response = $this->withSession(['cart.sim_ids' => [$sim->id]])->post(route('checkout.store'), [
            'customer_name' => 'Nguyễn Văn An',
            'customer_email' => 'an@example.com',
            'customer_phone' => '0987654321',
            'payment_method' => 'cod',
            'identity_verification_consent' => '1',
            'terms' => '1',
        ]);

        $response->assertInvalid([
            'delivery_email',
            'device_model',
            'esim_compatible',
            'activation_consent',
            'payment_method',
        ]);

        $this->withSession(['cart.sim_ids' => [$sim->id]])->post(route('checkout.store'), [
            'customer_name' => 'Nguyễn Văn An',
            'customer_email' => 'an@example.com',
            'customer_phone' => '0987654321',
            'delivery_email' => 'esim@example.com',
            'device_model' => 'iPhone 15 Pro',
            'esim_compatible' => '1',
            'activation_consent' => '1',
            'identity_verification_consent' => '1',
            'payment_method' => 'store',
            'terms' => '1',
        ])->assertInvalid(['payment_method']);
    }

    public function test_mixed_order_charges_physical_shipping_and_records_both_fulfillment_types(): void
    {
        $physical = Sim::factory()->create(['sim_type' => SimType::Prepaid, 'price' => 200000]);
        $esim = Sim::factory()->create(['sim_type' => SimType::Esim, 'price' => 250000]);

        $response = $this->withSession(['cart.sim_ids' => [$physical->id, $esim->id]])->post(route('checkout.store'), [
            'customer_name' => 'Nguyễn Văn An',
            'customer_email' => 'an@example.com',
            'customer_phone' => '0987654321',
            'province' => 'TP. Hồ Chí Minh',
            'district' => 'Quận 1',
            'ward' => 'Bến Nghé',
            'address_line' => '123 Nguyễn Huệ',
            'physical_sim_confirmation' => '1',
            'delivery_email' => 'esim@example.com',
            'device_model' => 'Samsung Galaxy S25',
            'esim_compatible' => '1',
            'activation_consent' => '1',
            'identity_verification_consent' => '1',
            'payment_method' => 'momo',
            'terms' => '1',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'fulfillment_type' => 'mixed',
            'subtotal' => 450000,
            'shipping_fee' => 30000,
            'total' => 480000,
        ]);
        $this->assertDatabaseHas('order_items', ['sim_id' => $physical->id, 'fulfillment_type' => 'physical']);
        $this->assertDatabaseHas('order_items', ['sim_id' => $esim->id, 'fulfillment_type' => 'esim']);
    }

    public function test_store_pickup_requires_store_and_has_no_shipping_fee(): void
    {
        $store = Warehouse::factory()->create(['is_pickup_point' => true, 'is_active' => true]);
        $sim = Sim::factory()->for($store)->create(['sim_type' => SimType::Prepaid, 'price' => 350000]);
        $payload = [
            'customer_name' => 'Nguyễn Văn An',
            'customer_email' => 'an@example.com',
            'customer_phone' => '0987654321',
            'delivery_method' => 'store_pickup',
            'payment_method' => 'store',
            'physical_sim_confirmation' => '1',
            'identity_verification_consent' => '1',
            'terms' => '1',
        ];

        $this->withSession(['cart.sim_ids' => [$sim->id]])
            ->post(route('checkout.store'), $payload)
            ->assertInvalid(['pickup_warehouse_id']);

        $this->withSession(['cart.sim_ids' => [$sim->id]])
            ->post(route('checkout.store'), [...$payload, 'pickup_warehouse_id' => $store->id])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'delivery_method' => 'store_pickup',
            'pickup_warehouse_id' => $store->id,
            'payment_method' => 'store',
            'payment_status' => 'pending',
            'shipping_fee' => 0,
            'total' => 350000,
        ]);
        $order = Order::query()->where('pickup_warehouse_id', $store->id)->firstOrFail();
        $this->assertDatabaseMissing('payments', ['order_id' => $order->id]);
    }

    public function test_store_pickup_rejects_cod_and_shipping_rejects_store_payment(): void
    {
        $store = Warehouse::factory()->create(['is_pickup_point' => true, 'is_active' => true]);
        $sim = Sim::factory()->for($store)->create(['sim_type' => SimType::Prepaid]);
        $basePayload = [
            'customer_name' => 'Nguyễn Văn An',
            'customer_email' => 'an@example.com',
            'customer_phone' => '0987654321',
            'physical_sim_confirmation' => '1',
            'identity_verification_consent' => '1',
            'terms' => '1',
        ];

        $this->withSession(['cart.sim_ids' => [$sim->id]])
            ->post(route('checkout.store'), [
                ...$basePayload,
                'delivery_method' => 'store_pickup',
                'pickup_warehouse_id' => $store->id,
                'payment_method' => 'cod',
            ])
            ->assertInvalid(['payment_method']);

        $this->withSession(['cart.sim_ids' => [$sim->id]])
            ->post(route('checkout.store'), [
                ...$basePayload,
                'delivery_method' => 'shipping',
                'province' => 'Hà Nội',
                'district' => 'Ba Đình',
                'ward' => 'Điện Biên',
                'address_line' => '18 Kim Mã',
                'payment_method' => 'store',
            ])
            ->assertInvalid(['payment_method']);
    }

    public function test_store_pickup_can_be_prepaid_online(): void
    {
        $store = Warehouse::factory()->create(['is_pickup_point' => true, 'is_active' => true]);
        $sim = Sim::factory()->for($store)->create(['sim_type' => SimType::Prepaid, 'price' => 450000]);

        $this->withSession(['cart.sim_ids' => [$sim->id]])
            ->post(route('checkout.store'), [
                'customer_name' => 'Nguyễn Văn An',
                'customer_email' => 'an@example.com',
                'customer_phone' => '0987654321',
                'delivery_method' => 'store_pickup',
                'pickup_warehouse_id' => $store->id,
                'payment_method' => 'vnpay',
                'physical_sim_confirmation' => '1',
                'identity_verification_consent' => '1',
                'terms' => '1',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $order = Order::query()->where('pickup_warehouse_id', $store->id)->firstOrFail();
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'provider' => 'vnpay',
            'amount' => 450000,
        ]);
    }

    public function test_esim_order_uses_digital_delivery_method(): void
    {
        $sim = Sim::factory()->create(['sim_type' => SimType::Esim, 'price' => 350000]);

        $this->withSession(['cart.sim_ids' => [$sim->id]])->post(route('checkout.store'), [
            'customer_name' => 'Nguyễn Văn An',
            'customer_email' => 'an@example.com',
            'customer_phone' => '0987654321',
            'delivery_email' => 'esim@example.com',
            'device_model' => 'iPhone 15 Pro',
            'esim_compatible' => '1',
            'activation_consent' => '1',
            'identity_verification_consent' => '1',
            'payment_method' => 'vnpay',
            'terms' => '1',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('orders', [
            'fulfillment_type' => 'esim',
            'delivery_method' => 'digital',
            'shipping_fee' => 0,
        ]);
    }
}
