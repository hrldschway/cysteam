<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PurchaseOrderItemCollection;
use App\Http\Resources\PurchaseOrderItemResource;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Services\Purchases\PurchaseOrderItemService;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

/**
 * @group Purchase Order Items
 * 
 * API routes to manage the Purchase Order item.
 */
class PurchaseOrderItemController extends Controller
{
    /**
     * Purchase Order Item List
     * 
     * Get the list of Purchase Order items of request Purchase Order from the database.
     * 
     * @urlParam Purchase Order int required Purchase Order ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK"
     */
    public function index(Request $request)
    {
        try {
            $purchaseOrder = PurchaseOrder::find($request->purchaseOrder);
            if (!$purchaseOrder) {
                return response()->json(['message' => 'The purchse order doesn\'t exist.'], 404);
            }
            $purchaseOrderItems = PurchaseOrderItem::select('purchase_order_items.*')
                ->selectRaw('receipt_entries.is_saved')
                ->join('items', 'items.id', 'purchase_order_items.item_id')
                ->join('receipt_entries', 'receipt_entries.purchase_order_item_id', 'purchase_order_items.id')
                ->where('purchase_order_items.purchase_order_id', $purchaseOrder->id);
            if ($request->search) {
                $purchaseOrderItems = $purchaseOrderItems->where('items.name', 'LIKE', '%' . $request->search . '%');
            }
            $purchaseOrderItems = $purchaseOrderItems->orderBy('items.name');
            if ($request->sortBy === 'reverse') {
                $purchaseOrderItems = $purchaseOrderItems->orderByDesc('items.name');
            }
            $purchaseOrderItems = $purchaseOrderItems->paginate();
            return response()->json(new PurchaseOrderItemCollection($purchaseOrderItems));
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }

    public function store(Request $request, PurchaseOrder $purchaseOrder, PurchaseOrderItemService $purchaseOrderItemService)
    {
        $validator = Validator::make($request->all(), [
            'item_id' => ['bail', 'required', 'exists:items,id', function ($attr, $value, $fail) use ($purchaseOrder) {
                if ($hasExistingPurchaseOrderItem = PurchaseOrderItem::where('purchase_order_id', $purchaseOrder->id)
                    ->where('item_id', $value)->exists()
                ) {
                    $fail('The purchase order item already exists.');
                }
            }],
            'supplier_id' => ['bail', 'nullable', 'exists:suppliers,id'],
            'supplier_item_id' => ['bail', 'nullable', 'exists:supplier_items,id'],
            'quantity' => ['bail', 'required', 'numeric', 'gt:0'],
            'price' => ['bail', 'required', 'numeric', 'gt:0'],
            'discount_rate' => ['bail', 'nullable', 'numeric'],
            'discount' => ['bail', 'nullable', 'numeric'],
            'discounted_price' => ['bail', 'nullable', 'numeric'],
            'sizes' => ['bail', 'nullable', 'json']
        ]);

        if ($validator->fails()) {
            throw new HttpResponseException(response()->json($validator->errors(), 422));
        }

        $purchaseOrderItem = $purchaseOrderItemService->generatePurchaseOrderItem(
            $purchaseOrder,
            $validator->validated()
        );

        return response()->json([
            'data' => new PurchaseOrderItemResource($purchaseOrderItem),
            'message' => 'The purchase order item has been created.'
        ]);
    }

    public function getItems(PurchaseOrder $purchaseOrder, Request $request)
    {
        $items = DB::table('items')->select('id')
            ->selectRaw('TRIM(name) as name');
        if ($request->search) {
            $items = $items->where('name', 'LIKE', '%' . $request->search . '%');
        }
        $items = $items->whereNotIn(
            'id',
            DB::table('purchase_order_items')->select('item_id')
                ->where('purchase_order_id', $purchaseOrder->id)
                ->where('id', '!=', $request->purchase_order_item_id)
                ->pluck('item_id')
        )->orderBy('name')->paginate();
        return response()->json($items->items());
    }
}
