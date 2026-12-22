<?php

namespace App\Models;

use Database\Factories\OrderItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'order_id', 'sim_id', 'sku', 'phone_number', 'category_name', 'package_name',
    'sim_type', 'fulfillment_type', 'package_snapshot', 'unit_price', 'quantity', 'total',
])]
class OrderItem extends Model
{
    /** @use HasFactory<OrderItemFactory> */
    use HasFactory;

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function sim(): BelongsTo
    {
        return $this->belongsTo(Sim::class);
    }

    protected function casts(): array
    {
        return [
            'package_snapshot' => 'array',
            'unit_price' => 'integer',
            'quantity' => 'integer',
            'total' => 'integer',
        ];
    }
}
