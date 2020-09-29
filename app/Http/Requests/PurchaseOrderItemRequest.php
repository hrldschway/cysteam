<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PurchaseOrderItemRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'quantity' => ['bail', 'required', 'numeric'],
            'price' => ['bail', 'required', 'numeric'],
            'medicine' => ['bail', 'required', 'exists:medicines,id'],
            'supplier' => ['bail', 'required', 'exists:suppliers,id'],
        ];
    }
}
