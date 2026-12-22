<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use App\Models\Sim;
use App\Services\CartService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        [$hasPhysicalSims, $hasEsims] = $this->cartFlags();

        return [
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
            'terms' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_name.required' => 'Vui lòng nhập tên người nhận.',
            'customer_email.required' => 'Vui lòng nhập email nhận thông báo.',
            'customer_phone.regex' => 'Số điện thoại người nhận không hợp lệ.',
            'province.required' => 'Vui lòng nhập tỉnh/thành phố.',
            'district.required' => 'Vui lòng nhập quận/huyện.',
            'ward.required' => 'Vui lòng nhập phường/xã.',
            'address_line.required' => 'Vui lòng nhập địa chỉ chi tiết.',
            'physical_sim_confirmation.accepted' => 'Vui lòng xác nhận bạn sẽ nhận SIM vật lý tại địa chỉ đã cung cấp.',
            'delivery_email.required' => 'Vui lòng nhập email nhận mã QR kích hoạt eSIM.',
            'delivery_email.email' => 'Email nhận mã QR eSIM chưa đúng định dạng.',
            'device_model.required' => 'Vui lòng nhập tên thiết bị sẽ cài đặt eSIM.',
            'esim_compatible.accepted' => 'Vui lòng xác nhận thiết bị của bạn có hỗ trợ eSIM và không bị khóa mạng.',
            'activation_consent.accepted' => 'Vui lòng đồng ý nhận và cài đặt mã QR eSIM theo hướng dẫn.',
            'identity_verification_consent.accepted' => 'Bạn cần đồng ý xác minh thông tin thuê bao chính chủ.',
            'payment_method.required' => 'Vui lòng chọn phương thức thanh toán.',
            'payment_method.not_in' => 'Đơn hàng có eSIM cần được thanh toán trực tuyến qua VNPAY hoặc MoMo trước khi kích hoạt.',
            'terms.accepted' => 'Bạn cần đồng ý với điều khoản mua hàng.',
        ];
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
