<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->uuid,
            'order_code' => $this->order_code,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'payment_method' => $this->payment_method->value,
            'payment_status' => $this->payment_status->value,
            'fulfillment_type' => $this->fulfillment_type->value,
            'fulfillment_label' => $this->fulfillment_type->label(),
            'subtotal' => $this->subtotal,
            'discount' => $this->discount,
            'shipping_fee' => $this->shipping_fee,
            'total' => $this->total,
            'customer' => [
                'name' => $this->customer_name,
                'email' => $this->customer_email,
                'phone' => $this->customer_phone,
            ],
            'items' => $this->whenLoaded('items', fn () => $this->items->map(fn ($item): array => [
                'phone_number' => $item->phone_number,
                'sku' => $item->sku,
                'category' => $item->category_name,
                'package_name' => $item->package_name,
                'sim_type' => $item->sim_type,
                'fulfillment_type' => $item->fulfillment_type,
                'package' => $item->package_snapshot,
                'unit_price' => $item->unit_price,
            ])),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
