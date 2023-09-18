<?php

namespace App\Http\Requests;

use App\Enums\CostingMethod;
use App\Enums\ItemType;
use App\Enums\UnitOfMeasurement;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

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
            'category_id' => ['nullable', 'exists:categories,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'section_id' => ['nullable', 'exists:sections,id'],
            'name' => ['required'],
            'item_code' => ['nullable', 'unique:items' . ($this->isMethod('put') ? ',item_code,' . $this->item->id : null)],
            'box_code' => ['nullable', 'unique:items' . ($this->isMethod('put') ? ',box_code,' . $this->item->id : null)],
            'package_code' => ['nullable', 'unique:items' . ($this->isMethod('put') ? ',package_code,' . $this->item->id : null)],
            'generic_name' => ['nullable'],
            'effects' => ['nullable'],
            'price' => ['required', 'numeric'],
            'costing_method' => ['required', new EnumValue(CostingMethod::class)],
            'reorder_point' => ['nullable', 'numeric', 'min:0', function ($attribute, $value, $onFailure) {
                return Str::contains($value, '-') ? $onFailure('The ' . str_replace('_', ' ', $attribute) . ' must be a valid number.') : null;
            }],
            'unit_of_measurement' => ['nullable', new EnumValue(UnitOfMeasurement::class)],
            'duration_before_expiration' => ['nullable', 'numeric', 'min:0', function ($attribute, $value, $onFailure) {
                return Str::contains($value, '-') ? $onFailure('The ' . str_replace('_', ' ', $attribute) . ' must be a valid number.') : null;
            }],
            'item_type' => ['bail', 'required', new EnumValue(ItemType::class)],
            'uom_quantity' => ['bail', 'nullable', 'numeric'],
            'width' => ['bail', 'nullable', 'numeric'],
            'height' => ['bail', 'nullable', 'numeric'],
            'length' => ['bail', 'nullable', 'numeric'],
            'weight' => ['bail', 'nullable', 'numeric'],
            'is_rewardable' => ['bail', 'nullable'],
            'reward_points' => ['bail', 'nullable', 'numeric', 'gte:0']
        ];
    }
}
