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
                'code' => $this->servicePackage?->code ?? $this->package_name,
                'name' => $this->servicePackage?->name ?? $this->package_name,
                'data' => $this->servicePackage?->data_benefit ?? $this->data_allowance,
                'onnet' => $this->servicePackage?->onnet_benefit,
                'offnet' => $this->servicePackage?->offnet_benefit,
                'sms' => $this->servicePackage?->sms_benefit ?? $this->sms_allowance,
                'utilities' => $this->servicePackage?->utilities ?? [],
                'free_data_apps' => $this->servicePackage?->free_data_apps ?? [],
                'monthly_fee' => $this->servicePackage?->price ?? $this->monthly_fee,
                'cycle_label' => $this->servicePackage?->cycle_label ?? 'Tháng',
                'commitment_months' => $this->servicePackage?->commitment_months ?? $this->commitment_months,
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
