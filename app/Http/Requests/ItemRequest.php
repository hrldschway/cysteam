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
            'item_code' => ['bail', 'nullable', 'unique:items' . ($this->isMethod('put') ? ',item_code,' . $this->item->id : null)],
            'box_code' => ['bail', 'nullable', 'unique:items' . ($this->isMethod('put') ? ',box_code,' . $this->item->id : null)],
            'package_code' => ['bail', 'nullable', 'unique:items' . ($this->isMethod('put') ? ',package_code,' . $this->item->id : null)],
            'generic_name' => ['bail', 'nullable'],
            'effects' => ['bail', 'nullable'],
            'price' => ['bail', 'required', 'numeric'],
            'costing_method' => ['bail', 'required', new EnumValue(CostingMethod::class)],
            'reorder_point' => ['bail', 'nullable'],
            'unit_of_measurement' => ['bail', 'nullable', new EnumValue(UnitOfMeasurement::class)],
            'duration_before_expiration' => ['bail', 'nullable', 'numeric'],
        ];
    }
}
