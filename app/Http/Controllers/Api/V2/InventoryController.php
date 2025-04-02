<?php

namespace App\Http\Controllers\Api\V2;

use App\Enums\InventoryState;
use App\Http\Controllers\Controller;
use App\Http\Resources\InventoryResource;
use App\Models\Inventory;
use App\Services\Models\InventoryService;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Throwable;

class InventoryController extends Controller
{
  protected InventoryService $inventoryService;

  public function __construct(InventoryService $inventoryService)
  {
    $this->inventoryService = $inventoryService;
  }

  private function inventoryValidator(Request $request)
  {
    if ($request->inventory) {
      $request->merge([
        'item_id' => $request->inventory->item_id
      ]);
    }

    return Validator::make($request->all(), [
      'item_id' => 'required|exists:items,id',
      'purchase_price' => 'required|numeric|min:0.01',
      'quantity' => 'required|numeric|gt:0',
      'warehouse_id' => 'nullable|exists:warehouses,id',
      'purchase_date' => 'required|date_format:Y-m-d',
      'state' => 'nullable|' . new EnumValue(InventoryState::class),
      'lot_number' => 'nullable|string',
      'expiration_at' => 'nullable|date_format:Y-m-d',
      'purchase_order_item_id' => 'nullable|exists:purchase_order_items,id',
    ], [
      'item_id.required' => 'Please select an item before proceeding.',
      'item_id.exists' => 'The selected item does not exist in our records. Please choose a valid item.',

      'quantity.required' => 'Please enter the quantity.',
      'quantity.numeric' => 'The quantity must be a valid number.',
      'quantity.gt' => 'The quantity must be a positive number.',

      'quantity.required' => 'Please enter the quantity.',
      'quantity.numeric' => 'The quantity must be a valid number.',
      'quantity.min' => 'The quantity must be at least 1.',

      'warehouse_id.exists' => 'The selected warehouse does not exist. Please choose a valid warehouse.',

      'purchase_date.required' => 'Please enter the purchase date.',
      'purchase_date.date_format' => 'The purchase date must be in the format YYYY-MM-DD.',

      'state.enum_value' => 'Invalid state selected. Please choose a valid inventory state.',

      'lot_number.string' => 'The lot number must be a valid text.',

      'expiration_at.date_format' => 'The expiration date must be in the format YYYY-MM-DD.',

      'purchase_order_item_id.exists' => 'The selected purchase order item does not exist. Please choose a valid purchase order item.',
    ]);
  }

  /**
   * Store a newly created inventory record.
   */
  public function store(Request $request)
  {
    try {
      $validator = $this->inventoryValidator($request);

      if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
      }
      $inventory = $this->inventoryService->createInventory($validator->validated());

      return response()->json([
        'status' => 'The inventory has been created.',
        'data' => new InventoryResource($inventory),
      ], 201);
    } catch (Throwable $th) {
      return response()->json(['message' => $th->getMessage()], 500);
    }
  }

  /**
   * Update an existing inventory record.
   */
  public function update(Inventory $inventory, Request $request)
  {
    try {
      $validator = $this->inventoryValidator($request);

      if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
      }
      $updatedInventory = $this->inventoryService->updateInventory($inventory, $validator->validated());

      return response()->json([
        'status' => 'The inventory was updated.',
        'data' => new InventoryResource($updatedInventory),
      ]);
    } catch (Throwable $th) {
      return response()->json(['message' => $th->getMessage()], 500);
    }
  }
}
