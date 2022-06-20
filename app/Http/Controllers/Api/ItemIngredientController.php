<?php

namespace App\Http\Controllers\Api;

use App\Enums\ItemType;
use App\Enums\UnitOfMeasurement;
use App\Http\Controllers\Controller;
use App\Http\Resources\ItemIngredientCollection;
use App\Http\Resources\ItemIngredientResource;
use App\Models\Item;
use App\Models\ItemIngredient;
use App\Models\ItemVariant;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;

/**
 * @group Item Ingredients
 * 
 * The API routes for creating, updating, retrieving and removing an Item Ingredient.
 */
class ItemIngredientController extends Controller
{
    protected function itemIngredientValidator(Request $request)
    {
        $itemIngredient = ItemIngredient::find($request->itemIngredient);
        $itemVariant = ItemVariant::find($request->itemVariant);

        return Validator::make($request->all(), [
            'ingredient_id' => [
                'bail', 'required', 'exists:items,id',
                function ($attribute, $value, $fail) use ($itemVariant, $itemIngredient) {
                    $isGoodsItem = Item::where('id', $value)->where('item_type', ItemType::GOODS)->exists();
                    if (!$isGoodsItem) {
                        $fail('Only goods item can be used as an ingredient.');
                    }

                    if (
                        $itemVariant && $itemVariant->itemIngredients()->where('ingredient_id', $value)->exists()
                        && (object_get($itemIngredient, 'ingredient_id', null) != $value)
                    ) {
                        $fail('The ingredient is already selected. Select another.');
                    }
                }
            ],
            'quantity' => ['bail', 'required', 'numeric', 'gt:0'],
            'cost' => ['bail', 'required', 'numeric', 'gt:0'],
            'unit_of_measurement' => ['nullable', new EnumValue(UnitOfMeasurement::class)]
        ], [
            'item_variant_id.exists' => 'Select a valid item variant.',
            'ingredient_id.required' => 'Select an ingredient.',
            'ingredient_id.exists' => 'Select a valid ingredient.',
            'quantity.gt' => 'Provide a valid quantity.',
            'cost.gt' => 'Provide a valid cost.',
        ]);
    }

    /**
     * Item Variant Ingredients
     * 
     * Get the ingredients of specified item variant.
     * If Item variant exists, it will fetch the item ingredients and return a 200 OK response.
     * If not, return a 404 Not Found response.
     * 
     * @urlParam itemVariant int required Item Variant ID No-example
     * 
     * @queryParam search string optional Filter the item ingredients of item variant by name. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"results":{"data":[{"id":1,"variant":{"name":"Medium Sized","acronym":"M"},
     * "ingredient":"Keratin Conditioning Therapy with Argan Oil x 22ml x 432's","quantity":"2.0000","cost":"4500.00",
     * "unit_of_measurement":null}],"current_page":1,"total":1,"from":1,"to":1,"per_page":15,"last_page":1,
     * "path":"http:\/\/127.0.0.1:8000\/api\/item-variants\/2\/item-ingredients","first_page_url":
     * "http:\/\/127.0.0.1:8000\/api\/item-variants\/2\/item-ingredients?page=1","last_page_url":
     * "http:\/\/127.0.0.1:8000\/api\/item-variants\/2\/item-ingredients?page=1","next_page_url":null,"prev_page_url":null}}
     */
    public function itemVariantIngredients(Request $request)
    {
        try {
            $itemVariant = ItemVariant::find($request->itemVariant);
            if ($itemVariant) {
                $itemIngredients = $itemVariant->itemIngredients();
                if ($request->search) {
                    $itemIngredients = $itemIngredients->whereHas('ingredient', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->search . '%')->orderBy('name');
                    });
                }
                $itemIngredients = $itemIngredients->paginate();

                return response()->json(['results' => new ItemIngredientCollection($itemIngredients)]);
            } else {
                return response()->json(['message' => 'The selected item variant doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again'], 500);
        }
    }

    /**
     * Create Item Ingredient
     * 
     * Attempt to validate and create an Item Ingredient using the request values.
     * If the values are valid, the Item Ingredient will be created and returns a 201 Created response.
     * 
     * @bodyParam item_variant_id int required Must be an ID of existing item variant. No-example
     * @bodyParam ingredient_id int required Must be an ID of existing item that has an item type 'Goods'. No-example
     * @bodyParam quantity numeric required Quantity of item. No-example
     * @bodyParam cost numerice required Cost of item ingredient. No-example
     * @bodyParam unit_of_measurement string optional Unit of measurement of item. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 422 scenario="Unprocessable Content" {"item_variant_id":["Select an item variant."],"ingredient_id":
     * ["Select an ingredient."],"quantity":["The quantity field is required."],"cost":["The cost field is required."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 201 scenario="Created" {"message": "The item ingredient has been created."}
     */
    public function store(Request $request)
    {
        try {
            $validator = $this->itemIngredientValidator($request);

            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $itemIngredient = new ItemIngredient($validator->validated());
            $itemIngredient->item_variant_id = $request->itemVariant;
            $itemIngredient->save();

            return response()->json(['message' => 'The item ingredient has been created.'], 201);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Update Item Ingredient
     * 
     * Attempt to validate and update an Item Ingredient using the request values.
     * If the values are valid, the Item Ingredient will be updated and returns a 200 OK response.
     * 
     * @urlParam itemIngredient int required Item Ingredient ID No-example
     * 
     * @bodyParam item_variant_id int required Must be an ID of existing item variant. No-example
     * @bodyParam ingredient_id int required Must be an ID of existing item that has an item type 'Goods'. No-example
     * @bodyParam quantity numeric required Quantity of item. No-example
     * @bodyParam cost numerice required Cost of item ingredient. No-example
     * @bodyParam unit_of_measurement string optional Unit of measurement of item. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 404 scenario="Not Found" {"message": "The item ingredient doesn't exist."}
     * @response 422 scenario="Unprocessable Content" {"item_variant_id":["Select an item variant."],"ingredient_id":
     * ["Select an ingredient."],"quantity":["The quantity field is required."],"cost":["The cost field is required."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message": "The item ingredient has been updated."}
     */
    public function update(Request $request)
    {
        try {
            $itemIngredient = ItemIngredient::find($request->itemIngredient);
            if ($itemIngredient) {
                $validator = $this->itemIngredientValidator($request);

                if ($validator->fails()) {
                    return response()->json($validator->errors(), 422);
                }

                $itemIngredient->fill($validator->validated());
                $itemIngredient->item_variant_id = $request->itemVariant;
                $itemIngredient->save();

                return response()->json(['message' => 'The item ingredient has been updated.']);
            } else {
                return response()->json(['message' => 'The item ingredient doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Show Item Ingredient
     * 
     * Attempt to fetch an item ingredient by ID.
     * If the item ingredient exists, the response will return the fetched item ingredient with 200 OK response.
     * Otherwise will return a 404 Not Found response.
     * 
     * @urlParam itemIngredient int required Item Ingredient ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message":"The item ingredient doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"result":{"id":1,"variant":{"name":"Medium Sized","acronym":"M"},
     * "ingredient":"Keratin Conditioning Therapy with Argan Oil x 22ml x 432's","quantity":"2.0000",
     * "cost":"4500.00","unit_of_measurement":null}}
     */
    public function show(Request $request)
    {
        try {
            $itemIngredient = ItemIngredient::find($request->itemIngredient);

            if ($itemIngredient) {
                return response()->json(['result' => new ItemIngredientResource($itemIngredient)]);
            } else {
                return response()->json(['message' => 'The item ingredient doesn\'t exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Delete Item Ingredient
     * 
     * Attempt to delete an item ingredient based on ID.
     * If the item ingredient exists, it will delete the item ingredient and return 200 OK response.
     * Otherwise will return a 404 Not Found response.
     * 
     * @urlParam itemIngredient int required Item Ingredient ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message":"The item ingredient doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message":"The item ingredient has been deleted."}
     */
    public function destroy(Request $request)
    {
        try {
            $itemIngredient = ItemIngredient::find($request->itemIngredient);

            if ($itemIngredient) {
                $itemIngredient->delete();

                return response()->json(['message' => 'The item ingredient has been deleted.']);
            } else {
                return response()->json(['message' => 'The item ingredient does not exist.'], 404);
            }
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    public function unitOfMeasurements()
    {
        $unitOfMeasurements = UnitOfMeasurement::getValues();

        $items = collect();
        foreach ($unitOfMeasurements as $unitOfMeasurement) {
            $items->push(['id' => $unitOfMeasurement, 'name' => Str::replace('_', ' ', UnitOfMeasurement::getKey($unitOfMeasurement))]);
        }

        return response()->json($items->all());
    }
}
