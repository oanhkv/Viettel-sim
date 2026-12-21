<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SimResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'sku' => $this->sku,
            'phone_number' => $this->phone_number,
            'formatted_phone_number' => $this->formattedPhoneNumber(),
            'prefix' => $this->prefix,
            'sim_type' => $this->sim_type->value,
            'sim_type_label' => $this->sim_type->label(),
            'number_patterns' => $this->number_patterns ?? [],
            'package' => [
                'name' => $this->package_name,
                'data' => $this->data_allowance,
                'voice_minutes' => $this->voice_minutes,
                'sms' => $this->sms_allowance,
                'monthly_fee' => $this->monthly_fee,
                'commitment_months' => $this->commitment_months,
            ],
            'price' => $this->price,
            'original_price' => $this->original_price,
            'status' => $this->status->value,
            'featured' => $this->is_featured,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'warehouse' => $this->whenLoaded('warehouse', fn () => ['id' => $this->warehouse->id, 'name' => $this->warehouse->name]),
        ];
    }
}
