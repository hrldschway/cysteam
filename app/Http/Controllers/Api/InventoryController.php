<?php

namespace App\Http\Controllers\Api;

use App\Enums\InventoryState;
use App\Enums\ItemType;
use App\Http\Controllers\Controller;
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
                    $inventories = $inventories->where('expiration_at', '<', Carbon::today());
                    break;
            }
            $inventories = $inventories->where('quantity', '>=', 1)->get();

            return response()->json(['results' => InventoryResource::collection($inventories)]);
        } catch (\Throwable $th) {
            return response()->json($th, 500);
        }
    }

    public function valuation(Request $request)
    {
        $items = Item::where('item_type', ItemType::GOODS)
            ->whereHas('inventories', function ($query) {
                $query->where('quantity', '>', 0);
            });
        if ($request->search) {
            $items = $items->where('name', 'LIKE', '%' . $request->search . '%')
                ->orWhereHas('brand', function ($query) use ($request) {
                    $query->where('name', 'LIKE', '%' . $request->search . '%');
                });
        }
        $items = $items->get();

        return response()->json(['results' => InventoryValuationResource::collection($items)]);
    }
}
