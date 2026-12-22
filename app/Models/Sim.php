<?php

namespace App\Models;

use App\Enums\SimStatus;
use App\Enums\SimType;
use Database\Factories\SimFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'category_id', 'warehouse_id', 'service_package_id', 'sku', 'phone_number', 'prefix', 'sim_type',
    'number_patterns', 'package_name', 'data_allowance', 'voice_minutes',
    'sms_allowance', 'commitment_months', 'monthly_fee', 'cost_price', 'price',
    'original_price', 'iccid', 'status', 'reserved_until', 'is_featured',
    'is_active', 'description',
])]
class Sim extends Model
{
    /** @use HasFactory<SimFactory> */
    use HasFactory, SoftDeletes;

    public function getRouteKeyName(): string
    {
        return 'phone_number';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function servicePackage(): BelongsTo
    {
        return $this->belongsTo(ServicePackage::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function inventoryTransactions(): HasMany
    {
        return $this->hasMany(InventoryTransaction::class);
    }

    public function isAvailable(): bool
    {
        return $this->is_active && $this->status === SimStatus::Available;
    }

    public function formattedPhoneNumber(): string
    {
        return substr($this->phone_number, 0, 4).'.'.substr($this->phone_number, 4, 3).'.'.substr($this->phone_number, 7);
    }

    protected function casts(): array
    {
        return [
            'sim_type' => SimType::class,
            'status' => SimStatus::class,
            'number_patterns' => 'array',
            'reserved_until' => 'datetime',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'voice_minutes' => 'integer',
            'sms_allowance' => 'integer',
            'commitment_months' => 'integer',
            'monthly_fee' => 'integer',
            'cost_price' => 'integer',
            'price' => 'integer',
            'original_price' => 'integer',
        ];
    }
}
