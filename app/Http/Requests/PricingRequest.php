<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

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
            'fixed_discount' => ['nullable', 'numeric', 'min:0', function($attribute, $value, $onFailure) {
                return Str::contains($value, '-') ? $onFailure('Enter a valid fixed discount.') : null;
            }],
            'is_percentage' => ['nullable'],
        ];
    }
}
