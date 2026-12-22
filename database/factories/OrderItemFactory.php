<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Sim;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<OrderItem> */
class OrderItemFactory extends Factory
{
    public function definition(): array
    {
        $sim = Sim::factory()->make();

        return [
            'order_id' => Order::factory(),
            'sim_id' => Sim::factory(),
            'sku' => $sim->sku,
            'phone_number' => $sim->phone_number,
            'category_name' => 'SIM số đẹp',
            'package_name' => $sim->package_name,
            'sim_type' => $sim->sim_type->value,
            'fulfillment_type' => 'physical',
            'unit_price' => $sim->price,
            'quantity' => 1,
            'total' => $sim->price,
        ];
    }
}
