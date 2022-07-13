<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\InventoryWithdrawalItemCollection;
use App\Http\Resources\InventoryWithdrawalItemResource;
use App\Http\Resources\InventoryWithdrawalResource;
use App\Models\InventoryWithdrawal;
use App\Models\InventoryWithdrawalItem;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * @group Request Withdrawal Items
 * 
 * API routes to manage the inventory request withdrawal item.
 */
class InventoryWithdrawalItemController extends Controller
{
    protected function inventoryWithdrawalItemValidator(Request $request)
    {
        $inventoryWithdrawal = InventoryWithdrawal::find($request->inventoryWithdrawal);
        $inventoryWithdrawalItem = InventoryWithdrawalItem::find($request->inventoryWithdrawalItem);
        return Validator::make(
            $request->all(),
            [
                'item_id' => ['bail', 'required', 'exists:items,id', function ($attribute, $value, $fail) use ($inventoryWithdrawal, $inventoryWithdrawalItem) {
                    if ($inventoryWithdrawal && !$inventoryWithdrawalItem) {
                        $exists = $inventoryWithdrawal->inventoryWithdrawalItems()->where('item_id', $value)->exists();
                        if ($exists) {
                            $fail('The item is already in use. Select another.');
                        }
                    }
                }],
                'quantity' => ['bail', 'required', 'numeric', 'gt:0', function ($attribute, $value, $fail) use ($request) {
                    $item = Item::find($request->item_id);
                    $inStock = object_get($item, 'in_stock', 0);
                    if ($inStock <= 0) {
                        $fail('The selected item has no stock.');
                    }
                    if ($inStock < $value) {
                        $fail('The item has insufficient stock.');
                    }
                }],
            ],
            [
                'item_id.required' => 'Select an item.',
                'item_id.exists' => 'The selected item doesn\'t exist. Select another.',
                'item_id.unique' => 'The selected item is already in use. Select another.',
                'quantity.required' => 'Provide a quantity.'
            ]
        );
    }

    /**
     * Request Withdrawal Item List
     * 
     * Get the list of request withdrawal items of request withdrawal from the database.
     * 
     * @urlParam inventoryWithdrawal int required Inventory Withdrawal ID No-example
     * 
     * @queryParam search string Filter the request withdrawal by description. No-example
     * @queryParam employee int Filter the request withdrawal made by specific employee. No-example
     * @queryParam filter string Filter the request withdrawal by their submission status. No-example
     * @queryParam sortBy string Sort the request withdrawal by date creation and alphabetical order. No-example
     * @queryParam page int Go to specific page. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK"
     */
    public function index(Request $request)
    {
        try {
            $inventoryWithdrawal = InventoryWithdrawal::find($request->inventoryWithdrawal);
            if (!$inventoryWithdrawal) {
                return response()->json(['message' => 'The request withdrawal doesn\'t exist.'], 404);
            }
            $inventoryWithdrawalItems = $inventoryWithdrawal->inventoryWithdrawalItems();
            $inventoryWithdrawalItems = $inventoryWithdrawalItems->whereHas('item', function ($query) use ($request) {
                if ($request->search) {
                    $query = $query->where('name', 'LIKE', '%' . $request->search . '%');
                }
                if ($request->sortBy == 'reverse') {
                    $query = $query->orderByDesc('name');
                } else {
                    $query = $query->orderBy('name');
                }
                return $query;
            });
            switch ($request->sortBy) {
                case 'highest':
                    $inventoryWithdrawalItems = $inventoryWithdrawalItems->orderByDesc('quantity');
                    break;
                case 'lowest':
                    $inventoryWithdrawalItems = $inventoryWithdrawalItems->orderBy('quantity');
                    break;
            }
            $inventoryWithdrawalItems = $inventoryWithdrawalItems->paginate();

            return response()->json(new InventoryWithdrawalItemCollection($inventoryWithdrawalItems));
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }

    /**
     * Create Request Withdrawal Item
     * 
     * Attempt to validate and create a inventory withdrawal item.
     * 
     * @urlParam inventoryWithdrawal int required Inventory Withdrawal ID No-example
     * 
     * @bodyParam item_id int required Item ID No-example
     * @bodyParam quantity number required Quantity No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 422 scenario="Unprocessable Content" {"item_id":["Select an item."],"quantity":["Provide a quantity."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 201 scenario="OK" {"status": "The request withdrawal item has been created."}
     */
    public function store(Request $request)
    {
        try {
            $inventoryWithdrawal = InventoryWithdrawal::find($request->inventoryWithdrawal);
            if (!$inventoryWithdrawal) {
                return response()->json(['message' => 'The request withdrawal doesn\'t exist.'], 404);
            }
            $validator = $this->inventoryWithdrawalItemValidator($request);
            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }
            DB::transaction(function () use ($inventoryWithdrawal, $validator) {
                $inventoryWithdrawalItem = new InventoryWithdrawalItem($validator->validated());
                $inventoryWithdrawalItem->inventory_withdrawal_id = $inventoryWithdrawal->id;
                $inventoryWithdrawalItem->save();
            });
            $inventoryWithdrawalItem = $inventoryWithdrawal->inventoryWithdrawalItems()
                ->where('item_id', $request->item_id)->first();
            return response()->json([
                'message' => 'The request withdrawal item has been created.',
                'data' => new InventoryWithdrawalItemResource($inventoryWithdrawalItem)
            ], 201);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
            ], 500);
        }
    }

    /**
     * Update Request Withdrawal Item
     * 
     * Attempt to validate and update the request withdrawal item.
     * 
     * @urlParam inventoryWithdrawal int required No-example
     * @urlParam inventoryWithdrawalItem int required No-example
     * 
     * @bodyParam item_id int required Item ID No-example
     * @bodyParam quantity number required Quantity No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 422 scenario="Unprocessable Content" {"item_id":["Select an item."],"quantity":["Provide a quantity."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 201 scenario="OK" {"status": "The request withdrawal item has been updated."}
     */
    public function update(Request $request)
    {
        try {
            $inventoryWithdrawal = InventoryWithdrawal::find($request->inventoryWithdrawal);
            if (!$inventoryWithdrawal) {
                return response()->json(['message' => 'The request withdrawal doesn\'t exist.'], 404);
            }
            $validator = $this->inventoryWithdrawalItemValidator($request);
            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }
            $inventoryWithdrawalItem = InventoryWithdrawalItem::find($request->inventoryWithdrawalItem);
            DB::transaction(function () use ($inventoryWithdrawalItem, $validator) {
                $inventoryWithdrawalItem->fill($validator->validated());
                $inventoryWithdrawalItem->save();
            });
            $inventoryWithdrawalItem = $inventoryWithdrawal->inventoryWithdrawalItems()
                ->where('item_id', $request->item_id)->first();
            return response()->json([
                'message' => 'The request withdrawal item has been updated.',
                'data' => new InventoryWithdrawalItemResource($inventoryWithdrawalItem)
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }

    /**
     * Show Request Withdrawal Item
     * 
     * Retrieve the request withdrawal item from the records.
     * 
     * @urlParam inventoryWithdrawal int required No-example
     * @urlParam inventoryWithdrawalItem int required No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 422 scenario="Unprocessable Content" {"item_id":["Select an item."],"quantity":["Provide a quantity."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 201 scenario="OK" {"id":143,"item":{"id":329,"name":"BITESIZE COOKIES & CREAM 80G 1 x 24 x 20"},"quantity":5,"cost":null}
     */
    public function show(Request $request)
    {
        try {
            $inventoryWithdrawal = InventoryWithdrawal::find($request->inventoryWithdrawal);
            if (!$inventoryWithdrawal) {
                return response()->json(['message' => 'The request withdrawal doesn\'t exist.'], 404);
            }
            $inventoryWithdrawalItem = InventoryWithdrawalItem::find($request->inventoryWithdrawalItem);
            if (!$inventoryWithdrawalItem) {
                return response()->json(['message' => 'The request withdrawal item doesn\'t exist.'], 404);
            }
            return response()->json(new InventoryWithdrawalItemResource($inventoryWithdrawalItem));
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }

    /**
     * Delete Request Withdrawal Item
     * 
     * Delete the request withdrawal item from the records.
     * 
     * @urlParam inventoryWithdrawal int required No-example
     * @urlParam inventoryWithdrawalItem int required No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 422 scenario="Unprocessable Content" {"item_id":["Select an item."],"quantity":["Provide a quantity."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 201 scenario="OK" {"message":"The request withdrawal item has been deleted."}
     */
    public function destroy(Request $request)
    {
        try {
            $inventoryWithdrawal = InventoryWithdrawal::find($request->inventoryWithdrawal);
            if (!$inventoryWithdrawal) {
                return response()->json(['message' => 'The request withdrawal doesn\'t exist.'], 404);
            }
            $inventoryWithdrawalItem = InventoryWithdrawalItem::find($request->inventoryWithdrawalItem);
            if (!$inventoryWithdrawalItem) {
                return response()->json(['message' => 'The request withdrawal item doesn\'t exist.'], 404);
            }
            DB::transaction(function () use ($inventoryWithdrawalItem) {
                $inventoryWithdrawalItem->delete();
            });
            return response()->json(['message' => 'The request withdrawal item has been deleted.']);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }
}
