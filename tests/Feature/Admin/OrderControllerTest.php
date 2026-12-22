<?php

namespace Tests\Feature\Admin;

use App\Enums\InventoryTransactionType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\SimStatus;
use App\Models\Category;
use App\Models\Order;
use App\Models\Sim;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class OrderControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_cancelling_order_releases_reserved_sim_and_records_inventory_transaction(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();
        $warehouse = Warehouse::factory()->create();
        $sim = Sim::factory()->for($category)->for($warehouse)->create([
            'status' => SimStatus::Reserved,
            'reserved_until' => now()->addHour(),
        ]);
        $order = Order::factory()->create([
            'uuid' => Str::uuid(),
            'status' => OrderStatus::Pending,
            'payment_method' => PaymentMethod::Cod,
        ]);
        $order->items()->create([
            'sim_id' => $sim->id,
            'sku' => $sim->sku,
            'phone_number' => $sim->phone_number,
            'category_name' => $category->name,
            'package_name' => $sim->package_name,
            'unit_price' => $sim->price,
            'quantity' => 1,
            'total' => $sim->price,
        ]);

        $response = $this->actingAs($admin)->put(route('admin.orders.update', $order), [
            'status' => OrderStatus::Cancelled->value,
            'admin_note' => 'Khách yêu cầu hủy.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => OrderStatus::Cancelled->value,
            'cancel_reason' => 'Khách yêu cầu hủy.',
        ]);
        $this->assertDatabaseHas('sims', [
            'id' => $sim->id,
            'status' => SimStatus::Available->value,
            'reserved_until' => null,
        ]);
        $this->assertDatabaseHas('inventory_transactions', [
            'sim_id' => $sim->id,
            'performed_by' => $admin->id,
            'type' => InventoryTransactionType::Release->value,
            'quantity' => 1,
            'reference_id' => $order->id,
        ]);
    }

    public function test_completing_store_payment_marks_order_as_paid(): void
    {
        $admin = User::factory()->admin()->create();
        $order = Order::factory()->create([
            'user_id' => null,
            'status' => OrderStatus::Confirmed,
            'payment_method' => PaymentMethod::Store,
            'payment_status' => PaymentStatus::Pending,
            'paid_at' => null,
        ]);

        $this->actingAs($admin)->put(route('admin.orders.update', $order), [
            'status' => OrderStatus::Completed->value,
            'admin_note' => 'Khách đã nhận SIM và thanh toán tại quầy.',
        ])->assertRedirect();

        $order->refresh();
        $this->assertSame(OrderStatus::Completed, $order->status);
        $this->assertSame(PaymentStatus::Paid, $order->payment_status);
        $this->assertNotNull($order->paid_at);
    }
}
