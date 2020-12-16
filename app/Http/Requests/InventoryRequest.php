<?php

namespace App\Http\Requests;

use App\Enums\InventoryState;
use App\Enums\TradeType;
use App\Enums\Warehouse;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class InventoryRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'medicine_id' => ['required', 'exists:medicines,id'],
            'purchase_price' => ['required', 'numeric'],
            'quantity' => ['required', 'numeric'],
            'trade_type' => [
                'required',
                new EnumValue(TradeType::class)
            ],
            'warehouse_id' => [
                'bail',
                'nullable',
                'exists:warehouses,id'
            ],
            'purchase_date' => ['required', 'date'],
            'state' => [
                'required',
                new EnumValue(InventoryState::class)
            ],
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function failedValidation(Validator $validator)
    {
        $this->session()->keep(['from', 'fromModelId']);

        throw (new ValidationException($validator))
                    ->errorBag($this->errorBag)
                    ->redirectTo($this->getRedirectUrl());
    }
}
