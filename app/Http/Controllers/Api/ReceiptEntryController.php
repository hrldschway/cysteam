<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReceiptEntryResource;
use App\Models\PurchaseOrderItem;
use App\Models\ReceiptEntryInventory;
use App\Services\Purchases\ReceiptEntryInventoryService;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReceiptEntryController extends Controller
{
    public function store(Request $request, PurchaseOrderItem $purchaseOrderItem, ReceiptEntryInventoryService $receiptEntryInventoryService)
    {
        $validator = Validator::make($request->all(), [
            'bank' => ['bail', 'nullable'],
            'check_number' => ['bail', 'nullable'],
            'quantity' => ['bail', 'required', 'numeric', function ($attr, $value, $fail) use ($purchaseOrderItem) {
                $receivedQuantity = ReceiptEntryInventory::selectRaw('SUM(quantity) AS received_quantity')
                    ->where(
                        'receipt_entry_id',
                        $purchaseOrderItem->receiptEntry()
                            ->select('id')->pluck('id')->first()
                    )->pluck('received_quantity')
                    ->first();
                if (bcsub($purchaseOrderItem->quantity, bcadd($receivedQuantity, $value, 2), 2) < 0) {
                    $fail('The received quantity exceeds the purchased quantity.');
                }
            }],
            'free_quantity' => ['bail', 'nullable', 'numeric'],
            'warehouse_id' => ['bail', 'nullable', 'exists:warehouses,id'],
            'purchase_date' => ['bail', 'nullable', 'date'],
            'expiration_at' => ['bail', 'nullable', 'date'],
            'lot_number' => ['bail', 'nullable'],
            'lot_expiration_date' => ['bail', 'nullable', 'date']
        ]);

        if ($validator->fails()) {
            throw new HttpResponseException(response()->json($validator->errors(), 422));
        }

        $receiptEntry = $receiptEntryInventoryService->generateReceiptEntryInventory(
            $purchaseOrderItem->purchaseOrder,
            $purchaseOrderItem->receiptEntry,
            $validator->validated()
        );

        return response()->json([
            'data' => new ReceiptEntryResource($receiptEntry),
            'message' => 'The receipt entry was created.'
        ]);
    }
}
