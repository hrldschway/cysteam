<?php

namespace App\Http\Requests;

use App\Enums\CostingMethod;
use App\Enums\UnitOfMeasurement;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

class ItemRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'category_id' => ['bail', 'nullable', 'exists:categories,id'],
            'brand_id' => ['bail', 'nullable', 'exists:brands,id'],
            'section_id' => ['bail', 'nullable', 'exists:sections,id'],
            'name' => ['bail', 'required'],
            'item_code' => ['bail', 'nullable', 'unique:items,item_code'],
            'box_code' => ['bail', 'nullable', 'unique:items,box_code'],
            'package_code' => ['bail', 'nullable', 'unique:items,package_code'],
            'generic_name' => ['bail', 'nullable'],
            'effects' => ['bail', 'nullable'],
            'price' => ['bail', 'required', 'numeric'],
            'costing_method' => ['bail', 'required', new EnumValue(CostingMethod::class)],
            'reorder_point' => ['bail', 'nullable'],
            'unit_of_measurement' => ['bail', 'nullable', new EnumValue(UnitOfMeasurement::class)],
        ];
    }
}
