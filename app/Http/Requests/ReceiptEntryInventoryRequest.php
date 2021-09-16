<?php

namespace App\Http\Requests;

use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

class ReceiptEntryInventoryRequest extends FormRequest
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
            'item_id' => ['bail', 'required', 'exists:items,id'],
            'receipt_entry_id' => ['bail', 'required', 'exists:receipt_entries,id'],
            'purchase_order_item_id' => ['bail', 'nullable', 'exists:purchase_order_items,id'],
            'purchase_price' => ['bail', 'required', 'numeric'],
            'quantity' => ['bail', 'required', 'numeric', 'min:0.1'],
            'warehouse_id' => ['bail', 'nullable', 'exists:warehouses,id'],
            'purchase_date' => ['required', 'date'],
            'lot_number' => ['bail', 'nullable'],
            'lot_expiration_date' => ['bail', 'nullable', 'date'],
        ];
    }
}
