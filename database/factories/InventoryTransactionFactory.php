<?php

namespace Database\Factories;

use App\Enums\InventoryTransactionType;
use App\Models\InventoryTransaction;
use App\Models\Sim;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<InventoryTransaction> */
class InventoryTransactionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'warehouse_id' => Warehouse::factory(),
            'sim_id' => Sim::factory(),
            'type' => InventoryTransactionType::Import,
            'quantity' => 1,
            'note' => 'Nhập kho ban đầu',
        ];
    }
}
