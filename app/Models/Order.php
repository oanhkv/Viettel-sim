<?php

namespace App\Models;

use App\Enums\FulfillmentType;
use App\Enums\DeliveryMethod;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'uuid', 'order_code', 'user_id', 'coupon_id', 'customer_name', 'customer_email',
    'customer_phone', 'fulfillment_type', 'delivery_method', 'province', 'district', 'ward', 'address_line',
    'pickup_warehouse_id',
    'delivery_email', 'device_model', 'preferred_delivery_time', 'physical_sim_confirmation',
    'esim_compatible', 'activation_consent', 'identity_verification_consent', 'subtotal',
    'discount', 'shipping_fee', 'total', 'status', 'payment_method', 'payment_status',
    'customer_note', 'admin_note', 'cancel_reason', 'confirmed_at', 'paid_at', 'completed_at',
])]
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function pickupWarehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'pickup_warehouse_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'fulfillment_type' => FulfillmentType::class,
            'delivery_method' => DeliveryMethod::class,
            'payment_method' => PaymentMethod::class,
            'payment_status' => PaymentStatus::class,
            'subtotal' => 'integer',
            'discount' => 'integer',
            'shipping_fee' => 'integer',
            'total' => 'integer',
            'physical_sim_confirmation' => 'boolean',
            'esim_compatible' => 'boolean',
            'activation_consent' => 'boolean',
            'identity_verification_consent' => 'boolean',
            'confirmed_at' => 'datetime',
            'paid_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }
}
