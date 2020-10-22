<?php

namespace App\Http\Requests;

use App\Enums\PurchaseOrderState;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

class PurchaseOrderRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => ['bail', 'required'],
            'description' => ['bail', 'nullable'],
            'state' => [
                'required',
                new EnumValue(PurchaseOrderState::class)
            ],
            'supplier' => [
                'bail', 'required', 'exists:suppliers,id'
            ]
        ];
    }
}
