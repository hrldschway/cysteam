<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SupplierDiscountRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'supplier_id' => ['bail', 'nullable', 'exists:suppliers,id'],
            'discount' => ['bail', 'numeric', 'required'],
            'is_percentage' => ['bail', 'boolean', 'required'],
            'description' => ['bail', 'required', 'min:5']
        ];
    }
}
