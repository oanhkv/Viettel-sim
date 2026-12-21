<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class UpdateSimRequest extends StoreSimRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $sim = $this->route('sim');

        $rules['sku'] = ['required', 'string', 'max:40', Rule::unique('sims', 'sku')->ignore($sim)];
        $rules['phone_number'] = ['required', 'regex:/^(03[2-9]|086|09[6-8])[0-9]{7}$/', Rule::unique('sims', 'phone_number')->ignore($sim)];
        $rules['iccid'] = ['nullable', 'digits_between:18,20', Rule::unique('sims', 'iccid')->ignore($sim)];

        return $rules;
    }
}
