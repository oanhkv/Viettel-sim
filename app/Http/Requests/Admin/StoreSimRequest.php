<?php

namespace App\Http\Requests\Admin;

use App\Enums\SimStatus;
use App\Enums\SimType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSimRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canAccessAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'warehouse_id' => ['required', 'exists:warehouses,id'],
            'sku' => ['required', 'string', 'max:40', 'unique:sims,sku'],
            'phone_number' => ['required', 'regex:/^(03[2-9]|086|09[6-8])[0-9]{7}$/', 'unique:sims,phone_number'],
            'sim_type' => ['required', Rule::enum(SimType::class)],
            'service_package_id' => ['nullable', 'exists:service_packages,id'],
            'number_patterns' => ['nullable', 'array'],
            'number_patterns.*' => ['string', 'max:50'],
            'package_name' => ['nullable', 'string', 'max:100'],
            'data_allowance' => ['nullable', 'string', 'max:100'],
            'voice_minutes' => ['required', 'integer', 'min:0'],
            'sms_allowance' => ['required', 'integer', 'min:0'],
            'commitment_months' => ['required', 'integer', 'min:0', 'max:36'],
            'monthly_fee' => ['required', 'integer', 'min:0'],
            'cost_price' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'integer', 'min:0'],
            'original_price' => ['nullable', 'integer', 'gte:price'],
            'iccid' => ['nullable', 'digits_between:18,20', 'unique:sims,iccid'],
            'status' => ['required', Rule::enum(SimStatus::class)],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone_number.regex' => 'Số thuê bao phải thuộc đầu số Viettel hợp lệ.',
            'phone_number.unique' => 'Số thuê bao đã tồn tại trong hệ thống.',
            'sku.unique' => 'Mã SKU đã tồn tại.',
            'original_price.gte' => 'Giá niêm yết phải lớn hơn hoặc bằng giá bán.',
        ];
    }
}
