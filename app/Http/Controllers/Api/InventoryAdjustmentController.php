<?php

namespace App\Http\Controllers\Api;

use App\Enums\AdjustmentType;
use App\Enums\GeneralInventoryType;
use App\Enums\TransactionType;
use App\Http\Controllers\Controller;
use App\Models\InventoryAdjustment;
use App\Traits\GeneralInventorable;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * @group Inventory Adjustments
 * 
 * API routes to manage inventory adjustments.
 */
class InventoryAdjustmentController extends Controller
{
    use GeneralInventorable;

    private function inventoryAdjustmentValidator(Request $request)
    {
        if ($request->inventoryAdjustment) {
            $request->merge([
                'item_id' => $request->inventoryAdjustment->item_id
            ]);
        }

        return Validator::make($request->all(), [
            'item_id' => ['required', 'exists:items,id'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'date' => ['required', 'date:Y-m-d'],
            'adjustment_type' => ['required', new EnumValue(AdjustmentType::class)],
            'transaction_type' => ['required', new EnumValue(TransactionType::class)],
            'reason' => ['nullable'],
            'is_subtracted' => ['required', 'boolean']
        ]);
    }

    /**
     * Create Inventory Adjustment
     * 
     * Attempt to validate and create a Inventory Adjustment using the request values.
     * If the values are valid, the Inventory Adjustment will be created and returns a 201 Created response.
     * 
     * @bodyParam item_id int required Must be an ID of existing item. No-example
     * @bodyParam quantity numeric required Quantity of item. No-example
     * @bodyParam date date required Date of inventory adjustment. No-example
     * @bodyParam adjustment_type string required Adjustment type of inventory adjustment. No-example
     * @bodyParam transaction_type string required Transaction type of inventory adjustment. No-example
     * @bodyParam reason string optional Reason of inventory adjustment. No-example
     * @bodyParam is_subtracted boolean required is deducted to inventory. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 422 scenario="Unprocessable Content" {"item_id":["Select an item."],
     * "quantity":["Provide a quantity."],"purchase_price":["Provide a purchase price."], 
     * "purchase_date":["Provide a purchase date."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 201 scenario="Created" {"message": "The Inventory Adjustment has been created."}
     */
    public function store(Request $request)
    {
        try {
            $validator = $this->inventoryAdjustmentValidator($request);
            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $inventoryAdjustment = new InventoryAdjustment($request->all());
            $inventoryAdjustment->user()->associate($request->user())->save();

            if ($inventoryAdjustment->is_subtracted == true) {
                $inventories = $inventoryAdjustment->item->inventories()->oldest()->get();
    
                $quantity = $inventoryAdjustment->quantity;
    
                foreach ($inventories as $inventory) {
                    if($quantity > $inventory->quantity) {
                        $quantity -= $inventory->quantity;
                        $inventory->quantity = 0;
                    } else {
                        $inventory->quantity -= $quantity;
                        $quantity = 0;
                    }
    
                    $inventory->save();
    
                    if($quantity === 0) {
                        continue;
                    }
                }
    
                $this->generateGeneralInventory($inventoryAdjustment, GeneralInventoryType::CREDIT());
            }

            return response()->json(['status' => 'The inventory adjustment was created']);
        } catch (\Throwable $th) {
            return response()->json('Unable to create inventory adjustment.', 500);
        }
    }
}
