<?php

namespace App\Models;

use Database\Factories\ServicePackageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'code', 'name', 'eligible_sim_type', 'price', 'billing_cycle', 'cycle_label',
    'data_benefit', 'onnet_benefit', 'offnet_benefit', 'sms_benefit', 'utilities',
    'free_data_apps', 'promotion_duration_months', 'minimum_commitment_fee',
    'commitment_months', 'policy_items', 'usage_instructions', 'priority_privileges',
    'renewal_instruction', 'balance_check_instruction', 'activation_note', 'is_active',
])]
class ServicePackage extends Model
{
    /** @use HasFactory<ServicePackageFactory> */
    use HasFactory;

    public function sims(): HasMany
    {
        return $this->hasMany(Sim::class);
    }

    /** @return array<string, mixed> */
    public function snapshot(): array
    {
        return [
            'code' => $this->code,
            'name' => $this->name,
            'price' => $this->price,
            'cycle_label' => $this->cycle_label,
            'data_benefit' => $this->data_benefit,
            'onnet_benefit' => $this->onnet_benefit,
            'offnet_benefit' => $this->offnet_benefit,
            'sms_benefit' => $this->sms_benefit,
            'utilities' => $this->utilities ?? [],
            'free_data_apps' => $this->free_data_apps ?? [],
            'promotion_duration_months' => $this->promotion_duration_months,
            'minimum_commitment_fee' => $this->minimum_commitment_fee,
            'commitment_months' => $this->commitment_months,
            'policy_items' => $this->policy_items ?? [],
            'usage_instructions' => $this->usage_instructions ?? [],
            'priority_privileges' => $this->priority_privileges ?? [],
            'renewal_instruction' => $this->renewal_instruction,
            'balance_check_instruction' => $this->balance_check_instruction,
            'activation_note' => $this->activation_note,
        ];
    }

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'utilities' => 'array',
            'free_data_apps' => 'array',
            'promotion_duration_months' => 'integer',
            'minimum_commitment_fee' => 'integer',
            'commitment_months' => 'integer',
            'policy_items' => 'array',
            'usage_instructions' => 'array',
            'priority_privileges' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
