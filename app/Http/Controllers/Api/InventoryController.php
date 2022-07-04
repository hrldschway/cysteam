<?php

namespace App\Http\Controllers\Api;

use App\Enums\InventoryState;
use App\Enums\ItemType;
use App\Helpers\AttributeAccessorHelper as AttributeAccessor;
use App\Http\Controllers\Controller;
use App\Http\Resources\InventoryCollection;
use App\Http\Resources\InventoryResource;
use App\Http\Resources\InventoryValuationResource;
use App\Models\Inventory;
use App\Models\Item;
use App\Traits\InventoryTrait;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Throwable;

/**
 * @group Inventories
 * 
 * API routes to manage inventories.
 */
class InventoryController extends Controller
{
    use InventoryTrait;

    private function inventoryValidator(Request $request)
    {
        if ($request->inventory) {
            $request->merge([
                'item_id' => $request->inventory->item_id
            ]);
        }

        return Validator::make($request->all(), [
            'item_id' => ['required', 'exists:items,id'],
            'purchase_price' => ['required', 'numeric', 'gt:0'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'warehouse_id' => ['nullable', 'exists:warehouses,id'],
            'purchase_date' => ['required', 'date:Y-m-d'],
            'state' => ['nullable', new EnumValue(InventoryState::class)],
            'lot_number' => ['nullable'],
            'expiration_at' => ['nullable', 'date:Y-m-d'],
            'purchase_order_item_id' => ['nullable', 'exists:purchase_order_items,id']
        ]);
    }

    /**
     * Create Inventory
     * 
     * Attempt to validate and create a Inventory using the request values.
     * If the values are valid, the Inventory will be created and returns a 201 Created response.
     * 
     * @bodyParam item_id int required Must be an ID of existing item. No-example
     * @bodyParam quantity numeric required Quantity of item. No-example
     * @bodyParam purchase_price numeric required Purchase Price of Inventory. No-example
     * @bodyParam warehouse_id int optional Must be an ID of existing warehouse. No-example
     * @bodyParam purchase_date date required Purchase Date of item. No-example
     * @bodyParam lot_number string optional Lot Number of item. No-example
     * @bodyParam expiration_at date optional Expiration Date of item. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 422 scenario="Unprocessable Content" {"item_id":["Select an item."],
     * "quantity":["Provide a quantity."],"purchase_price":["Provide a purchase price."], 
     * "purchase_date":["Provide a purchase date."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 201 scenario="Created" {"message": "The Inventory has been created."}
     */
    public function store(Request $request)
    {
        try {
            $validator = $this->inventoryValidator($request);
            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $inventory = new Inventory($request->all());
            $inventory->user()->associate($request->user())->save();
            $hasException = $this->storeInventory($inventory);

            if ($hasException) {
                return response()->json($hasException, 500);
            }

            return response()->json(['status' => 'The inventory was created']);
        } catch (\Throwable $th) {
            return response()->json('Unable to create inventory.', 500);
        }
    }

    /**
     * Update Inventory
     * 
     * Attempt to fetch an Inventory by ID.
     * If the inventory exists, it will validate and update an inventory based on the value from the request.
     * If the value are valid the inventory will be created and returns a 200 OK response.
     * Otherwise, the request will fail and return a 422 Unprocessable Content response.
     * 
     * @urlParam id int required Inventory ID No-example
     * 
     * @bodyParam quantity numeric required Quantity of item. No-example
     * @bodyParam purchase_price numeric required Purchase Price of Inventory. No-example
     * @bodyParam warehouse_id int optional Must be an ID of existing warehouse. No-example
     * @bodyParam purchase_date date required Purchase Date of item. No-example
     * @bodyParam lot_number string optional Lot Number of item. No-example
     * @bodyParam expiration_at date optional Expiration Date of item. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 422 scenario="Unprocessable Content" {"item_id":["Select an item."],
     * "quantity":["Provide a quantity."],"purchase_price":["Provide a purchase price."], 
     * "purchase_date":["Provide a purchase date."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 201 scenario="Created" {"message": "The Inventory was updated."}
     */
    public function update(Request $request, Inventory $inventory)
    {
        try {
            $validator = $this->inventoryValidator($request);
            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $inventory->fill($request->all());

            $previousPrice = Arr::get($inventory->getOriginal(), 'purchase_price', 0);
            $inventory->purchase_price = $request->purchase_price;
            $inventory->save();

            $hasException = $this->updateInventory($inventory, $previousPrice);

            if ($hasException) {
                return response()->json('Unable to generate item and inventory histories.', 500);
            }

            return response()->json(['status' => 'The inventory was updated.']);
        } catch (Throwable $th) {
            return response()->json('Unable to update inventory.', 500);
        }
    }

    /**
     * Expiry Watcher
     * 
     * Check if can get the list of inventories along with the additional information about the list and return a 200 OK response.
     * 
     * Otherwise, the request will fail if you are unauthenticated and return a 401 Unauthenticated response.
     * 
     * @queryParam search string Filter the inventories by name. No-example
     * @queryParam filter string Filter the inventory by expired, upcoming, and no-date. No-example
     * @queryParam page int Go to specific page. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"results":{"data":[{"id":1,"item":"Food", "quantity": "10", "lot_number": "123456", "expiration_date": "2021-05-09"}],
     * "current_page":1,"total":1,"from":1,"to":1,"per_page":15,
     * "last_page":1,"path":"http:\/\/127.0.0.1:8000\/api\/inventories/expiryWatcher","first_page_url":"http:\/\/127.0.0.1:8000\/api\/inventories/expiryWatcher?page=1",
     * "last_page_url":"http:\/\/127.0.0.1:8000\/api\/inventories/expiryWatcher?page=1","next_page_url":null,"prev_page_url":null}}
     */

    public function expiryWatcher(Request $request)
    {
        try {
            $inventories = Inventory::query();
            if ($request->search) {
                $inventories = $inventories->whereHas('item', function ($query) use ($request) {
                    $query->where('name', 'LIKE', '%' . $request->search . '%');
                });
            }
            switch ($request->filter) {
                case 'upcoming':
                    $inventories = $inventories->where('expiration_at', '>=', Carbon::today());
                    break;
                case 'expired':
                    $inventories = $inventories->where('expiration_at', '<', Carbon::today());
                    break;
                case 'no-date':
                    $inventories = $inventories->whereNull('expiration_at');
                    break;
                default:
                    $inventories = $inventories->where('expiration_at', '>=', Carbon::today());
                    break;
            }
            $inventories = $inventories->where('quantity', '>=', 1)->paginate();
            
            return response()->json(['results' => new InventoryCollection($inventories)]);
        } catch (\Throwable $th) {
            return response()->json(['message' => 'Something went wrong. Try again.'], 500);
        }
    }

    /**
     * Inventory Valuation
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated"}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"result":{"inventory_value":"8000", "retail_value":"6000", "potential_profit":"2000", "margin":"26.5"}}
     */
    public function valuation(Request $request)
    {
        $items = Item::select('id', 'price', 'item_type')
            ->whereHas('inventories', function ($query) {
                $query->where('quantity', '>', 0);
            })->get();

        $totalInventoryValue = round($items->sum('inventory_value'), 2);
        $totalRetailValue = round($items->sum('retail_value'), 2);
        $totalPotentialProfit = round($items->sum('potential_profit'), 2);
        $totalMargin = round(AttributeAccessor::divnum($items->sum('potential_profit'), $items->sum('retail_value')) * 100, 2);

        return response()->json(['results' => [
            'inventory_value' => $totalInventoryValue,
            'retail_value' => $totalRetailValue,
            'potential_profit' => $totalPotentialProfit,
            'margin' => $totalMargin
        ]]);
    }

    /**
     * Show Item Iventories
     * 
     * Get the Item Iventories.
     * 
     * @urlParam item int required item ID No-example
     * 
     * @queryParam sort string
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated"}
     * @response 404 scenario="Not Found" {"message": "The item doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK" {"data":[ {"id": 1383,"item": {"id": 2,"name": "Keratin Conditioning Therapy with Argan Oil x 22ml x 432's",
     * "item_code": "148 090157 5901 8"},"quantity": 6840,"lot_number": null,"expiration_at": null,"purchase_price": "4.36","created_at": "March 8, 2022"},
     * "path":"http:\/\/127.0.0.1:8000\/api\/inventories/item/\2/","first_page_url":
     * "http:\/\/127.0.0.1:8000\/api\/inventories/item/\2/?page=1","last_page_url":
     * "http:\/\/127.0.0.1:8000\/api\/inventories/item/\2/?page=1","next_page_url":null,
     * "prev_page_url":null}
     */
    public function itemInventories(Request $request)
    {
        try {
            $item = Item::find($request->item);
            
            if ($item) {
                $itemInventories = $item->inventories()->relatedInventoriesOfItem($request->search, $request->sortBy);

                $itemInventories = $itemInventories->paginate();

                return response()->json(new InventoryCollection($itemInventories));
            } else {
                return response()->json(['message' => 'No inventory found.'], 404);
            }

        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th,
            ]);
        }
    }
}
