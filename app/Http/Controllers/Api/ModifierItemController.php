<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ModifierItemCollection;
use App\Http\Resources\ModifierItemResource;
use App\Models\Modifier;
use App\Models\ModifierItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * @group Modifier Items
 * 
 * The API routes for creating, updating, retrieving and removing a Modifier Item.
 */
class ModifierItemController extends Controller
{
    protected function modifierItemValidator(Request $request)
    {
        $modifier = Modifier::find($request->modifier);
        $modifierItem = ModifierItem::find($request->modifierItem);
        return Validator::make($request->all(), [
            'item_id' => ['bail', 'required', 'exists:items,id', function ($attribute, $value, $fail) use ($modifier, $modifierItem) {
                if (
                    $modifier && $modifier->modifierItems()->where('item_id', $value)
                    ->where('id', '!=', object_get($modifierItem, 'id', null))->exists()
                ) {
                    $fail('The item has an existing modifier item. Select another.');
                }
            }],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'price' => ['required', 'numeric', 'gt:0']
        ], [
            'item_id.required' => 'Select an item.',
            'quantity.required' => 'Provide a quantity.',
            'price.required' => 'Provide a price.'
        ]);
    }

    /**
     * Modifier Modifier Items
     * 
     * Get the modifier items of specified modifier.
     * If Modifier exists, it will fetch the modifier items and return a 200 OK response.
     * If not, return a 404 Not Found response.
     * 
     * @urlParam modifier int required Modifier ID No-example
     * 
     * @queryParam search string optional Filter the modifier items of modifier by item name. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"data":[{"id":8,"item":{"id":15,"name":"Crema de Fruta"},"quantity":"13.000",
     * "price":"150.00"},{"id":9,"item":null,"quantity":"1.000","price":"50.00"}],"current_page":1,"total":2,
     * "from":1,"to":2,"per_page":15,"last_page":1,"path":"http:\/\/127.0.0.1:8000\/api\/modifiers\/8\/modifier-items",
     * "first_page_url":"http:\/\/127.0.0.1:8000\/api\/modifiers\/8\/modifier-items?page=1","last_page_url":
     * "http:\/\/127.0.0.1:8000\/api\/modifiers\/8\/modifier-items?page=1","next_page_url":null,"prev_page_url":null}
     */
    public function index(Request $request)
    {
        try {
            $modifier = Modifier::find($request->modifier);
            if ($modifier) {
                $modifierItems = $modifier->modifierItems();
                if ($request->search) {
                    $modifierItems = $modifierItems->whereHas('item', function ($query) use ($request) {
                        $query->where('name', 'LIKE', '%' . $request->search . '%');
                    });
                }
                $modifierItems = $modifierItems->paginate();
                return response()->json(new ModifierItemCollection($modifierItems));
            }
            return response()->json(['message' => 'The modifier doesn\'t exist.'], 404);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }

    /**
     * Create Modifier Item
     * 
     * Attempt to validate and create a Modifier Item using the request values.
     * If the values are valid, the Modifier Item will be created and returns a 201 Created response.
     * 
     * @urlParam modifier int required Modifier ID No-example
     * 
     * @bodyParam item_id int required Must be an ID of existing item. No-example
     * @bodyParam quantity numeric required Quantity of item. No-example
     * @bodyParam price numeric required Price of modifier item. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 422 scenario="Unprocessable Content" {"item_id":["Select an item."],
     * "quantity":["Provide a quantity."],"price":["Provide a price."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 201 scenario="Created" {"message": "The modifier item has been created."}
     */
    public function store(Request $request)
    {
        try {
            $modifier = Modifier::find($request->modifier);
            if ($modifier) {
                $validator = $this->modifierItemValidator($request);
                if ($validator->fails()) {
                    return response()->json($validator->errors(), 422);
                }
                DB::transaction(function () use ($modifier, $validator) {
                    $modifierItem = new ModifierItem($validator->validated());
                    $modifierItem->modifier_id = $modifier->id;
                    $modifierItem->save();
                });
                return response()->json(['message' => 'The modifier item has been created.'], 201);
            }
            return response()->json(['message' => 'The modifier doesn\'t exist.'], 404);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again',
                'error' => $th
            ], 500);
        }
    }

    /**
     * Show Modifier Item
     * 
     * Attempt to fetch an modifier item by ID.
     * If the modifier item exists, the response will return the fetched modifier item with 200 OK response.
     * Otherwise will return a 404 Not Found response.
     * 
     * @urlParam modifier int required Modifier ID No-example
     * @urlParam modifierItem int required Modifier Item ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message":"The modifier item doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"id":8,"item":{"id":15,"name":"Crema de Fruta"},"quantity":"13.000","price":"150.00"}
     */
    public function show(Request $request)
    {
        try {
            $modifierItem = ModifierItem::find($request->modifierItem);
            if ($modifierItem) {
                return response()->json(new ModifierItemResource($modifierItem));
            }
            return response()->json(['message' => 'The modifier item doesn\'t exist.'], 404);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }

    /**
     * Update Modifier Item
     * 
     * Attempt to validate and update a Modifier Item using the request values.
     * If the values are valid, the Modifier Item will be updated and returns a 200 OK response.
     * 
     * @urlParam modifier int required Modifier ID No-example
     * @urlParam modifierItem int required Modifier Item ID No-example
     * 
     * @bodyParam item_id int required Must be an ID of existing item. No-example
     * @bodyParam quantity numeric required Quantity of item. No-example
     * @bodyParam price numeric required Price of modifier item. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 404 scenario="Not Found" {"message": "The modifier item doesn't exist."}
     * @response 422 scenario="Unprocessable Content" {"item_id":["Select an item."],
     * "quantity":["Provide a quantity."],"price":["Provide a price."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message": "The modifier item has been updated."}
     */
    public function update(Request $request)
    {
        try {
            $modifier = Modifier::find($request->modifier);
            if ($modifier) {
                $modifierItem = ModifierItem::find($request->modifierItem);
                if ($modifierItem) {
                    $validator = $this->modifierItemValidator($request);
                    if ($validator->fails()) {
                        return response()->json($validator->errors(), 422);
                    }
                    DB::transaction(function () use ($modifierItem, $validator) {
                        $modifierItem->fill($validator->validated());
                        $modifierItem->save();
                    });
                    return response()->json(['message' => 'The modifier item has been updated.']);
                }
                return response()->json(['message' => 'The modifier item doesn\'t exist.'], 404);
            }
            return response()->json(['message' => 'The modifier doesn\'t exist.'], 404);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }

    /**
     * Delete Modifier Item
     * 
     * Attempt to delete an modifier item based on ID.
     * If the modifier item exists, it will delete the modifier item and return 200 OK response.
     * Otherwise will return a 404 Not Found response.
     * 
     * @urlParam modifierItem int required Modifier Item ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message":"The modifier item doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"message":"The modifier item has been deleted."}
     */
    public function destroy(Request $request)
    {
        try {
            $modifierItem = ModifierItem::find($request->modifierItem);
            if ($modifierItem) {
                $modifierItem->delete();
                return response()->json(['message' => 'The modifier item has been deleted.']);
            }
            return response()->json(['message' => 'The modifier item doesn\'t exist.'], 404);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }
}
