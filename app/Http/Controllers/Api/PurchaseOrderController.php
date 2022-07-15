<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PurchaseOrderResource;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;

/**
 * @group Purchase Order
 * 
 * API routes to manage the Purchase Order.
 */
class PurchaseOrderController extends Controller
{
    /**
     * Show Purchase Order
     * 
     * Attempt to fetch a Purchase Order by ID.
     * If the Purchase Order exists, the response will return the fetched Purchase Order with 200 OK response.
     * Otherwise will return a 404 Not Found response.
     * 
     * @urlParam purchaseOrder int required Purchase Order ID No-example
     * 
     * @response 401 scenario="Unauthorized" {"message": "Unathenticated."}
     * @response 404 scenario="Not Found" {"message":"The Purchase Order doesn't exist."}
     * @response 500 scenario="Internal Server Error" {"message": "Something went wrong. Try again."}
     * @response 200 scenario="OK"
     */
    public function show(Request $request)
    {
        try {
            $purchaseOrder = PurchaseOrder::find($request->purchaseOrder);
            if (!$purchaseOrder) {
                return response()->json(['message' => 'The purchase order doesn\'t exist.'], 404);
            }
            return response()->json(new PurchaseOrderResource($purchaseOrder));
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Something went wrong. Try again.',
                'error' => $th
            ], 500);
        }
    }
}
