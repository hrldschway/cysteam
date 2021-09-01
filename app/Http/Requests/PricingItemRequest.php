<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PricingItemRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'item_id' => ['required', 'exists:items,id'],
            'discount' => ['numeric', 'min:0'],
            'discount_rate' => ['numeric', 'min:0', 'max:100'],
        ];
    }
}
