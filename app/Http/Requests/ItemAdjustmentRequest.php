<?php

namespace App\Http\Requests;

use App\Enums\CartItemState;
use App\Rules\Sizes\Quantity;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

class ItemAdjustmentRequest extends FormRequest
{
    public function rules()
    {
        dd($this->cartItem);
        return [
            'state' => ['nullable', new EnumValue(CartItemState::class)],
            "is_returned" => ['nullable'],
            "sizes" => ['nullable'],
            'adjust_size_quantity.*' => [new Quantity($this->cartItem)],
            'adjust_pcs_quantity' => [new Quantity($this->cartItem, true)],
            "notes" => ['nullable']
        ];
    }
}
