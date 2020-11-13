<?php

namespace App\Http\Requests;

use App\Enums\StockAdjustmentTransaction;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

class StockAdjustmentRequest extends FormRequest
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
            'transaction' => ['required', new EnumValue(StockAdjustmentTransaction::class)],
            'medicine_id' => ['required', 'exists:medicines,id'],
            'receipt_number' => ['nullable'],
            'notes' => ['required'],
            'quantity' => ['required', 'numeric']
        ];
    }
}
