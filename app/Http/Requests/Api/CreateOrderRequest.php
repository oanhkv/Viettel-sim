<?php

namespace App\Http\Requests\Api;

use App\Enums\PaymentMethod;
use App\Enums\SimType;
use App\Models\Sim;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $simTypes = Sim::query()
            ->whereIn('id', array_filter((array) $this->input('sim_ids', []), 'is_numeric'))
            ->pluck('sim_type');
        $hasEsims = $simTypes->contains(SimType::Esim->value);
        $hasPhysicalSims = $simTypes->contains(fn (string $type): bool => $type !== SimType::Esim->value);

        return [
            'sim_ids' => ['required', 'array', 'min:1', 'max:5'],
            'sim_ids.*' => ['integer', 'distinct', 'exists:sims,id'],
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'regex:/^(0[3-9])[0-9]{8}$/'],
            'province' => [Rule::requiredIf($hasPhysicalSims), 'nullable', 'string', 'max:100'],
            'district' => [Rule::requiredIf($hasPhysicalSims), 'nullable', 'string', 'max:100'],
            'ward' => [Rule::requiredIf($hasPhysicalSims), 'nullable', 'string', 'max:100'],
            'address_line' => [Rule::requiredIf($hasPhysicalSims), 'nullable', 'string', 'max:255'],
            'preferred_delivery_time' => ['nullable', 'string', 'max:100'],
            'physical_sim_confirmation' => $hasPhysicalSims ? ['required', 'accepted'] : ['nullable'],
            'delivery_email' => [Rule::requiredIf($hasEsims), 'nullable', 'email', 'max:255'],
            'device_model' => [Rule::requiredIf($hasEsims), 'nullable', 'string', 'max:150'],
            'esim_compatible' => $hasEsims ? ['required', 'accepted'] : ['nullable'],
            'activation_consent' => $hasEsims ? ['required', 'accepted'] : ['nullable'],
            'identity_verification_consent' => ['accepted'],
            'coupon_code' => ['nullable', 'string', 'max:30'],
            'payment_method' => [
                'required',
                Rule::enum(PaymentMethod::class),
                Rule::notIn($hasEsims ? [PaymentMethod::Cod->value] : []),
            ],
            'customer_note' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
