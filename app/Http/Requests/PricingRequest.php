<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PricingRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => ['required'],
            'description' => ['nullable'],
            'discount_rate' => ['nullable', 'integer', 'between:0,100'],
            'sales_discount' => ['nullable', 'integer', 'between:0,100'],
            'fixed_discount' => ['nullable', 'numeric', 'min:0'],
            'is_percentage' => ['nullable'],
        ];
    }
}
