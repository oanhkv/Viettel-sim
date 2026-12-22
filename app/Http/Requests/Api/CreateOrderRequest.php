<?php

namespace App\Http\Requests\Api;

use App\Enums\DeliveryMethod;
use App\Enums\PaymentMethod;
use App\Enums\SimType;
use App\Models\Sim;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateOrderRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        [, $hasPhysicalSims] = $this->simTypeFlags();

        if ($hasPhysicalSims && ! $this->filled('delivery_method')) {
            $this->merge(['delivery_method' => DeliveryMethod::Shipping->value]);
        }
    }

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        [$hasEsims, $hasPhysicalSims] = $this->simTypeFlags();
        $deliveryMethod = $this->string('delivery_method', DeliveryMethod::Shipping->value)->toString();
        $shipsToAddress = $hasPhysicalSims && $deliveryMethod === DeliveryMethod::Shipping->value;
        $picksUpAtStore = $hasPhysicalSims && $deliveryMethod === DeliveryMethod::StorePickup->value;
        $allowedPaymentMethods = match (true) {
            $hasEsims => [PaymentMethod::Vnpay->value, PaymentMethod::Momo->value],
            $picksUpAtStore => [
                PaymentMethod::Store->value,
                PaymentMethod::Vnpay->value,
                PaymentMethod::Momo->value,
            ],
            default => [
                PaymentMethod::Cod->value,
                PaymentMethod::Vnpay->value,
                PaymentMethod::Momo->value,
            ],
        };

        return [
            'sim_ids' => ['required', 'array', 'min:1', 'max:5'],
            'sim_ids.*' => ['integer', 'distinct', 'exists:sims,id'],
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'regex:/^(0[3-9])[0-9]{8}$/'],
            'delivery_method' => $hasPhysicalSims
                ? ['required', Rule::enum(DeliveryMethod::class), Rule::notIn([DeliveryMethod::Digital->value])]
                : ['nullable'],
            'province' => [Rule::requiredIf($shipsToAddress), 'nullable', 'string', 'max:100'],
            'district' => [Rule::requiredIf($shipsToAddress), 'nullable', 'string', 'max:100'],
            'ward' => [Rule::requiredIf($shipsToAddress), 'nullable', 'string', 'max:100'],
            'address_line' => [Rule::requiredIf($shipsToAddress), 'nullable', 'string', 'max:255'],
            'pickup_warehouse_id' => [
                Rule::requiredIf($picksUpAtStore),
                'nullable',
                Rule::exists('warehouses', 'id')->where(fn ($query) => $query
                    ->where('is_active', true)
                    ->where('is_pickup_point', true)),
            ],
            'preferred_delivery_time' => ['nullable', 'string', 'max:100'],
            'physical_sim_confirmation' => $hasPhysicalSims ? ['required', 'accepted'] : ['nullable'],
            'delivery_email' => [Rule::requiredIf($hasEsims), 'nullable', 'email', 'max:255'],
            'device_model' => [Rule::requiredIf($hasEsims), 'nullable', 'string', 'max:150'],
            'esim_compatible' => $hasEsims ? ['required', 'accepted'] : ['nullable'],
            'activation_consent' => $hasEsims ? ['required', 'accepted'] : ['nullable'],
            'identity_verification_consent' => ['accepted'],
            'coupon_code' => ['nullable', 'string', 'max:30'],
            'payment_method' => ['required', Rule::in($allowedPaymentMethods)],
            'customer_note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        [$hasEsims, $hasPhysicalSims] = $this->simTypeFlags();
        $picksUpAtStore = $hasPhysicalSims
            && $this->string('delivery_method')->toString() === DeliveryMethod::StorePickup->value;

        return [
            'pickup_warehouse_id.required' => 'Vui lòng chọn cửa hàng Viettel để nhận SIM.',
            'pickup_warehouse_id.exists' => 'Cửa hàng nhận SIM không tồn tại hoặc đang tạm ngưng phục vụ.',
            'payment_method.in' => match (true) {
                $hasEsims => 'Đơn hàng có eSIM chỉ hỗ trợ thanh toán trực tuyến qua VNPAY hoặc MoMo.',
                $picksUpAtStore => 'Khi nhận tại cửa hàng, vui lòng chọn thanh toán tại cửa hàng, VNPAY hoặc MoMo.',
                default => 'Khi giao tận nơi, vui lòng chọn thanh toán khi nhận hàng, VNPAY hoặc MoMo.',
            },
        ];
    }

    /** @return array{bool, bool} */
    private function simTypeFlags(): array
    {
        $simTypes = Sim::query()
            ->whereIn('id', array_filter((array) $this->input('sim_ids', []), 'is_numeric'))
            ->pluck('sim_type');

        return [
            $simTypes->contains(SimType::Esim->value),
            $simTypes->contains(fn (string $type): bool => $type !== SimType::Esim->value),
        ];
    }
}
