<?php

namespace App\Http\Controllers\api;

use App\Enums\ModeOfPayment;
use App\Enums\PurchaseOrderState;
use App\Http\Controllers\Controller;
use App\Http\Resources\PurchaseOrderResource;
use App\Models\PurchaseOrder;
use App\Services\PurchaseOrder\PurchaseOrderService;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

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

    public function store(Request $request, PurchaseOrderService $purchaseOrderService)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['bail', 'required'],
            'description' => ['bail', 'nullable'],
            'state' => ['bail', 'required', new EnumValue(PurchaseOrderState::class)],
            'total_item_amount' => ['bail', 'required', 'numeric', 'gte:0'],
            'total_item_discount' => ['bail', 'required', 'numeric', 'gte:0'],
            'total_amount' => ['bail', 'required', 'numeric', 'gte:0'],
            'total_amount_discount' => ['bail', 'required', 'numeric', 'gte:0'],
            'payable_amount' => ['bail', 'nullable', 'numeric', 'gte:0'],
            'terms' => ['bail', 'nullable'],
            'transaction_number_type' => ['bail', 'nullable'],
            'transaction_number' => ['bail', 'nullable'],
            'transaction_number_date' => ['bail', 'nullable'],
            'mode_of_payment' => ['bail', 'required', new EnumValue(ModeOfPayment::class)],
            'bank' => ['bail', 'nullable'],
            'check_number' => ['bail', 'nullable'],
            'supplier_id' => ['bail', 'nullable'],
            'supplier_receipt_type' => ['bail', 'nullable'],
            'supplier_receipt_date' => ['bail', 'nullable']
        ]);

        if ($validator->fails()) {
            throw new HttpResponseException(response()->json($validator->errors(), 422));
        }

        try {
            $purchaseOrder = $purchaseOrderService->generatePurchaseOrder($request->all());
            return response()->json([
                'data' => $purchaseOrder,
                'message' => 'The purchase order has been created.'
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
        }
    }
}
