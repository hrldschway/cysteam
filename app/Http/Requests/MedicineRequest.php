<?php

namespace App\Http\Requests;

use App\Enums\Category;
use App\Enums\CostingMethod;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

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
            'effects' => ['bail', 'nullable'],
            'item_price' => ['bail', 'required', 'numeric'],
            'costing_method' => ['bail', 'required', new EnumValue(CostingMethod::class)],
            'is_prescribed' => ['bail', 'nullable'],
            'reorder_point' => ['bail', 'nullable'],
            'category' => ['bail', 'sometimes', new EnumValue(Category::class)],
            'brand_id' => ['bail', 'nullable', 'exists:brands,id'],
        ];
    }
}
