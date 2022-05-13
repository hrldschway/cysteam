<?php

namespace App\Http\Controllers\Api;

use App\Enums\ItemType;
use App\Enums\UnitOfMeasurement;
use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\ItemIngredient;
use App\Models\ItemVariant;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ItemIngredientController extends Controller
{
    protected function itemIngredientValidator(Request $request)
    {
        $itemVariant = ItemVariant::find($request->item_variant_id);

        return Validator::make($request->all(), [
            'item_variant_id' => ['required', 'exists:item_variants,id'],
            'ingredient_id' => [
                'bail', 'required', 'exists:items,id',
                function ($attribute, $value, $fail) use ($itemVariant) {
                    $isGoodsItem = Item::where('id', $value)->where('item_type', ItemType::GOODS)->exists();
                    if (!$isGoodsItem) {
                        $fail('Only goods item can be used as an ingredient.');
                    }

                    if ($itemVariant && $itemVariant->itemIngredients()->where('ingredient_id', $value)->exists()) {
                        $fail('The ingredient is already selected.');
                    }
                }
            ],
            'quantity' => ['bail', 'required', 'numeric', 'gt:0'],
            'cost' => ['bail', 'required', 'numeric', 'gt:0'],
            'unit_of_measurement' => ['nullable', new EnumValue(UnitOfMeasurement::class)]
        ], [
            'item_variant_id.required' => 'Select an item variant.',
            'item_variant_id.exists' => 'Select a valid item variant.',
            'ingredient_id.required' => 'Select an ingredient.',
            'ingredient_id.exists' => 'Select a valid ingredient.',
            'quantity.gt' => 'Provide a valid quantity.',
            'cost.gt' => 'Provide a valid cost.',
        ]);
    }

    public function store(Request $request)
    {
        $validator = $this->itemIngredientValidator($request);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $itemIngredient = new ItemIngredient($validator->validated());
        $itemIngredient->save();

        return response()->json(['status' => 'The item ingredient has been created.'], 201);
    }
}
