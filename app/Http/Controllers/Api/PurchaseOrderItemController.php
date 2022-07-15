<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PurchaseOrderItemCollection;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;

/**
 * @group Purchase Order Items
 * 
 * API routes to manage the inventory Purchase Order item.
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
            $purchaseOrderItems = $purchaseOrder->purchaseOrderItems();
            $purchaseOrderItems = $purchaseOrderItems->whereHas('item', function ($query) use ($request) {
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
            $purchaseOrderItems = $purchaseOrderItems->paginate();

            return response()->json(new PurchaseOrderItemCollection($purchaseOrderItems));
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }
}
