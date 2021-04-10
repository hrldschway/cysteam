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
            'item_id' => ['bail', 'required', 'exists:items,id'],
            'purchase_price' => ['bail', 'required', 'numeric'],
            'quantity' => ['bail', 'required', 'numeric'],
            // 'trade_type' => ['bail', 'required', new EnumValue(TradeType::class)],
            'warehouse_id' => ['bail', 'nullable', 'exists:warehouses,id'],
            'purchase_date' => ['required', 'date'],
            'state' => ['bail', 'nullable', new EnumValue(InventoryState::class)],
            'lot_number' => ['bail', 'nullable'],
            'lot_expiration_date' => ['bail', 'nullable', 'date'],
            'purchase_order_item_id' => ['bail', 'nullable', 'exists:purchase_order_items,id']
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
