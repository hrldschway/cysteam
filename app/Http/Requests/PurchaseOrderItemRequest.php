<?php

namespace App\Http\Requests;

use App\Enums\PurchaseOrderItemState;
use App\Models\PurchaseOrderItem;
use App\Rules\ItemUnique;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

class PurchaseOrderItemRequest extends FormRequest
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
            'quantity' => ['bail', 'required', 'numeric'],
            'price' => ['bail', 'required', 'numeric'],
            'discount_rate' => ['bail', 'required', 'numeric', 'min:0', 'max:100'],
            'discount' => ['bail', 'required', 'numeric'],
            'discounted_price' => ['bail', 'required', 'numeric'],
        ];
    }
}
