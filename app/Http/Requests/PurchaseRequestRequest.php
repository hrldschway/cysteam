<?php

namespace App\Http\Requests;

use BenSampo\Enum\Rules\EnumValue;
use App\Enums\PurchaseRequestState;
use Illuminate\Foundation\Http\FormRequest;

class PurchaseRequestRequest extends FormRequest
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
                'bail',
                'required',
                new EnumValue(PurchaseRequestState::class)
            ],
            'supplier' => [
                'bail', 'required', 'exists:suppliers,id'
            ]
        ];
    }
}
