<?php

namespace App\Http\Requests;

use App\Enums\DeliveryMethod;
use App\Enums\PaymentMethod;
use App\Models\Sim;
use App\Services\CartService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        [$hasPhysicalSims] = $this->cartFlags();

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
        [$hasPhysicalSims, $hasEsims] = $this->cartFlags();
        $deliveryMethod = $this->string('delivery_method', DeliveryMethod::Shipping->value)->toString();
        $shipsToAddress = $hasPhysicalSims && $deliveryMethod === DeliveryMethod::Shipping->value;
        $picksUpAtStore = $hasPhysicalSims && $deliveryMethod === DeliveryMethod::StorePickup->value;
        $allowedPaymentMethods = match (true) {
            $hasEsims => [
                PaymentMethod::Vnpay->value,
                PaymentMethod::Momo->value,
            ],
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
            'terms' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required' => 'Vui lòng nhập tên người nhận.',
            'customer_email.required' => 'Vui lòng nhập email nhận thông báo.',
            'customer_phone.regex' => 'Số điện thoại người nhận không hợp lệ.',
            'delivery_method.required' => 'Vui lòng chọn giao tận nơi hoặc nhận tại cửa hàng.',
            'delivery_method.enum' => 'Hình thức nhận SIM không hợp lệ.',
            'province.required' => 'Vui lòng nhập tỉnh/thành phố.',
            'district.required' => 'Vui lòng nhập quận/huyện.',
            'ward.required' => 'Vui lòng nhập phường/xã.',
            'address_line.required' => 'Vui lòng nhập địa chỉ chi tiết.',
            'pickup_warehouse_id.required' => 'Vui lòng chọn cửa hàng Viettel bạn muốn đến nhận SIM.',
            'pickup_warehouse_id.exists' => 'Cửa hàng nhận SIM không tồn tại hoặc đang tạm ngưng phục vụ.',
            'physical_sim_confirmation.accepted' => 'Vui lòng xác nhận bạn hiểu đây là SIM vật lý và sẽ nhận SIM theo hình thức đã chọn.',
            'delivery_email.required' => 'Vui lòng nhập email nhận mã QR kích hoạt eSIM.',
            'delivery_email.email' => 'Email nhận mã QR eSIM chưa đúng định dạng.',
            'device_model.required' => 'Vui lòng nhập tên thiết bị sẽ cài đặt eSIM.',
            'esim_compatible.accepted' => 'Vui lòng xác nhận thiết bị của bạn có hỗ trợ eSIM và không bị khóa mạng.',
            'activation_consent.accepted' => 'Vui lòng đồng ý nhận và cài đặt mã QR eSIM theo hướng dẫn.',
            'identity_verification_consent.accepted' => 'Bạn cần đồng ý xác minh thông tin thuê bao chính chủ.',
            'payment_method.required' => 'Vui lòng chọn phương thức thanh toán.',
            'payment_method.in' => $this->paymentMethodMessage(),
            'terms.accepted' => 'Bạn cần đồng ý với điều khoản mua hàng.',
        ];
    }

    private function paymentMethodMessage(): string
    {
        [$hasPhysicalSims, $hasEsims] = $this->cartFlags();
        $picksUpAtStore = $hasPhysicalSims
            && $this->string('delivery_method')->toString() === DeliveryMethod::StorePickup->value;

        return match (true) {
            $hasEsims => 'Đơn hàng có eSIM chỉ hỗ trợ thanh toán trực tuyến qua VNPAY hoặc MoMo.',
            $picksUpAtStore => 'Khi nhận tại cửa hàng, vui lòng chọn thanh toán tại cửa hàng, VNPAY hoặc MoMo.',
            default => 'Khi giao tận nơi, vui lòng chọn thanh toán khi nhận hàng, VNPAY hoặc MoMo.',
        };
    }

    /** @return array{bool, bool} */
    private function cartFlags(): array
    {
        $items = app(CartService::class)->items();

        if ($items->isEmpty()) {
            return [true, false];
        }

        return [
            $items->contains(fn (Sim $sim): bool => ! $sim->sim_type->isEsim()),
            $items->contains(fn (Sim $sim): bool => $sim->sim_type->isEsim()),
        ];
    }
}
