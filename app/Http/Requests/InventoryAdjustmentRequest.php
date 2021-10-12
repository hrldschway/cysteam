<?php

namespace App\Http\Requests;

use App\Enums\AdjustmentType;
use App\Enums\TransactionType;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

class InventoryAdjustmentRequest extends FormRequest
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
            'date' => ['bail', 'date'],
            'adjustment_type' => ['bail', 'required', new EnumValue(AdjustmentType::class)],
            'transaction_type' => ['bail', 'required', new EnumValue(TransactionType::class)],
            'quantity' => ['bail', 'required', 'numeric'],
            'reason' => ['bail', 'required'],
            'is_subtracted' => ['bail', 'boolean', 'required'],
        ];
    }
}
