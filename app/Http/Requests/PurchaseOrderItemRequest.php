<?php

namespace App\Http\Requests;

use App\Enums\PurchaseOrderItemState;
use App\Rules\MedicineUnique;
use BenSampo\Enum\Rules\EnumValue;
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
            'medicine_id' => ['bail', 'required', 'exists:medicines,id', ($this->isMethod('post') ? new MedicineUnique($this->route('purchaseOrder')) : null)],
            'supplier_id' => ['bail', 'required', 'exists:suppliers,id'],
            'state' => [
                'required',
                new EnumValue(PurchaseOrderItemState::class)
            ],
        ];
    }
}
