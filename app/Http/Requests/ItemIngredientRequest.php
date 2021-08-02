<?php

namespace App\Http\Requests;

use App\Enums\UnitOfMeasurement;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

class ItemIngredientRequest extends FormRequest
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
            'ingredient_id' => ['bail', 'required', 'exists:items,id'],
            'quantity' => ['bail', 'required', 'numeric', 'min:0.1'],
            'unit_of_measurement' => ['nullable', new EnumValue(UnitOfMeasurement::class)],
        ];
    }
}
