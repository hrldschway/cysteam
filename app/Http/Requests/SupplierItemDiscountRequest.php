<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SupplierItemDiscountRequest extends FormRequest
{
       /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'supplier_item_id' => ['bail', 'required', 'exists:supplier_items,id'],
            'discount' => ['bail', 'numeric', 'required'],
            'is_percentage' => ['bail', 'boolean', 'required'],
            'description' => ['bail', 'required']
        ];
    }
}
