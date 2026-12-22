<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'recipient_name' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'regex:/^(0[3-9])[0-9]{8}$/'],
            'province' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'ward' => ['required', 'string', 'max:100'],
            'address_line' => ['required', 'string', 'max:255'],
            'is_default' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'recipient_name.required' => 'Vui lòng nhập tên người nhận.',
            'phone.required' => 'Vui lòng nhập số điện thoại nhận hàng.',
            'phone.regex' => 'Số điện thoại nhận hàng không hợp lệ.',
            'province.required' => 'Vui lòng nhập tỉnh hoặc thành phố.',
            'district.required' => 'Vui lòng nhập quận hoặc huyện.',
            'ward.required' => 'Vui lòng nhập phường hoặc xã.',
            'address_line.required' => 'Vui lòng nhập số nhà và tên đường.',
        ];
    }
}
