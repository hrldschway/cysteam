<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use BenSampo\Enum\Rules\EnumValue;
use App\Enums\CostingMethod;

class MedicineRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => ['bail', 'required'],
            'generic_name' => ['bail', 'required'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'effects' => ['bail', 'required'],
            'item_price' => ['bail', 'required', 'numeric'],
            'costing_method' => ['required', new EnumValue(CostingMethod::class)],
            'is_prescribed' => ['nullable'],
            'reorder_point' => ['required'],
        ];
    }
}
