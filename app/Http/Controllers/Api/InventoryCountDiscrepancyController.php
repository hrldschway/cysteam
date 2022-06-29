<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InventoryCountDiscrepancy;
use App\Models\Item;
use App\Traits\InventoryCountDiscrepancyTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;

/**
 * @group Inventory Count Discrepancy
 * 
 * The API routes for creating a Inventory Count Discrepancy.
 */
class InventoryCountDiscrepancyController extends Controller
{
    use InventoryCountDiscrepancyTrait;

    private function getLatestDiscrepancyDate($itemId)
    {
        $item = Item::find($itemId);
        $latestInventoryCountDiscrepancy = $item ? $item->inventoryCountDiscrepancies()->latest()->first() : null;
        return object_get($latestInventoryCountDiscrepancy, 'date', Carbon::yesterday());
    }

    private function validatorMessages($latestDiscrepancyDate)
    {
        $startDate = Carbon::parse($latestDiscrepancyDate)
            ->addDay()->format('F j, Y');

        $endDate = Carbon::today()->format('F j, Y');

        if (Carbon::parse($startDate)->diffInDays($endDate) > 1) {
            $dateErrorMessage = 'between ' . $startDate . ' to ' . $endDate . '.';
        } else {
            $dateErrorMessage = 'of ' . $startDate . '.';
        }

        return [
            'selectedItem.required' => 'Please select an item.',
            'selectedItem.exists'   => 'Please select a valid item.',
            'date.after' => 'The date must be ' . $dateErrorMessage,
            'date.before_or_equal' => 'The date must be ' . $dateErrorMessage,
        ];
    }

    private function inventoryCountDiscrepancyValidator(Request $request)
    {
        $itemId = object_get($request->item, 'id', $request->item_id);
        $latestDiscrepancyDate = $this->getLatestDiscrepancyDate($itemId);
        return Validator::make($request->all(), [
            'item_id' => ['required', 'exists:items,id'],
            'date' => ['required', 'after:' . $latestDiscrepancyDate, 'before_or_equal:' . Carbon::today()],
            'actual_inventory' => ['required', 'numeric', function ($attribute, $value, $fail) use ($request) {
                $item = Item::find($request->item_id);
                $totalItemInventoryQuantity = $item ? $item->inventories()->selectRaw('SUM(quantity) as quantity')->sum('quantity') : false;
                if ($totalItemInventoryQuantity === false) {
                    $fail('The selected item does not exists in the records.');
                }
                if ($value == $totalItemInventoryQuantity) {
                    $fail('The actual inventory quantity must not be equal to total item inventory quantity.');
                }
            }]
        ], $this->validatorMessages($latestDiscrepancyDate));
    }
    /**
     * Create Inventory Count Discrepancy
     * 
     * Attempt to validate and create a Inventory Count Discrepancy using the request values.
     * If the values are valid, the Inventory Count Discrepancy will be created and returns a 201 Created response.
     * 
     * @bodyParam item_id int required Must be an ID of existing item. No-example
     * @bodyParam actual_inventory numeric required Actual Inventory of item. No-example
     * @bodyParam date date required Date of inventory count discrepancy. No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unauthenticated."}
     * @response 422 scenario="Unprocessable Content" {"item_id":["Select an item."],
     * "actual_inventory":["Provide a actual inventory."],"date":["Provide a date."]}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 201 scenario="Created" {"message": "The inventory count discrepancy has been created."}
     */
    public function store(Request $request)
    {
        try {
            $validator = $this->inventoryCountDiscrepancyValidator($request);
            if ($validator->fails()) {
                return response()->json($validator->errors(), 422);
            }

            $item = Item::find($request->item_id);
            $totalItemInventoryQuantity = $item->inventories()->selectRaw('SUM(quantity) as quantity')->sum('quantity');
            $discrepancy = $request->actual_inventory - $totalItemInventoryQuantity;

            $inventoryCountDiscrepancy = new InventoryCountDiscrepancy([
                'item_id' => $request->item_id,
                'quantity' => $totalItemInventoryQuantity,
                'actual_inventory' => $request->actual_inventory,
                'discrepancy' => $discrepancy,
                'date' => $request->date,
            ]);
            $inventoryCountDiscrepancy->save();

            $hasException = $this->adjustInventoryQuantities($item, $inventoryCountDiscrepancy);
            if ($hasException) {
                return response()->json('Cannot adjust the quantities of inventories using the inventory count discrepancy.');
            }

            return response()->json('The inventory count discrepancy has been created.');
        } catch (\Throwable $th) {
        dump($th);
            return response()->json('Cannot create inventory count discrepancy.');
        }
    }
}
