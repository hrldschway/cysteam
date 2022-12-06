<?php

namespace App\Http\Requests;

use App\Enums\Condition;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

class CollateralRequest extends FormRequest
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
            'collateral_type_id' => ['bail', 'required', 'exists:collateral_types,id'],
            'borrower_id' => ['bail', 'required', 'exists:borrowers,id'],
            'product_name' => ['bail', 'required'],
            'value' => ['bail', 'required', 'numeric'],
            'serial_number' => ['bail', 'nullable'],
            'model_name' => ['bail', 'nullable'],
            'model_number' => ['bail', 'nullable'],
            'condition' => ['bail', 'nullable', new EnumValue(Condition::class)],
            'description' => ['bail', 'nullable'],
            'manufactured_date' => ['bail', 'nullable', 'date']
        ];
    }
}
