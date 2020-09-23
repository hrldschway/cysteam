<?php

namespace App\Http\Requests;

use App\Enums\InventoryState;
use App\Enums\TradeType;
use App\Enums\Warehouse;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

class InventoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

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
            'cost_price' => ['required', 'numeric'],
            'item_price' => ['required', 'numeric'],
            'quantity' => ['required', 'numeric'],
            'trade_type' => [
                'required',
                new EnumValue(TradeType::class)
            ],
            'warehouse' => [
                'required',
                new EnumValue(Warehouse::class)
            ],
            'purchase_date' => ['required', 'date'],
            'state' => [
                'required',
                new EnumValue(InventoryState::class)
            ],
        ];
    }
}
