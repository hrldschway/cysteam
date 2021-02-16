<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SupplierItemRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'item_id' => ['bail', 'required', 'exists:items,id'],
            'price' => ['bail', 'required', 'numeric'],
            'remarks' => ['bail', 'nullable'],
            'discount_rate' => ['bail', 'nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }
}
