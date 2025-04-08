<?php

namespace App\Http\Controllers\Api\V2;

use App\Enums\ModeOfPayment;
use App\Enums\PurchaseOrderState;
use App\Http\Resources\PurchaseOrderResource;
use App\Services\Purchases\PurchaseOrderService;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PurchaseOrderController
{
  private function puchaseOrderValidator(Request $request)
  {
    return Validator::make($request->all(), [
      'supplier_id' => ['bail', 'required', 'exists:suppliers,id'],
      'name' => ['bail', 'required'],
      'description' => ['bail', 'nullable'],
      'state' => ['bail', 'required', new EnumValue(PurchaseOrderState::class)],
      'terms' => ['bail', 'nullable'],
      'transaction_number_type' => ['bail', 'nullable'],
      'transaction_number' => ['bail', 'nullable'],
      'transaction_number_date' => ['bail', 'nullable'],
      'mode_of_payment' => ['bail', 'required', new EnumValue(ModeOfPayment::class)],
      'bank' => ['bail', 'nullable'],
      'check_number' => ['bail', 'nullable'],
      'supplier_id' => ['bail', 'nullable'],
      'supplier_receipt_type' => ['bail', 'nullable'],
      'supplier_receipt_date' => ['bail', 'nullable'],
      'items' => ['bail', 'required', 'array'],
      'items.*.id' => ['bail', 'required', 'exists:items,id'],
      'items.*.quantity' => ['bail', 'required', 'numeric'],
      'items.*.price' => ['bail', 'required', 'numeric'],
      'items.*.discount_rate' => ['bail', 'nullable', 'numeric', 'between:0,100'],
      'items.*.discounted_price' => ['bail', 'required', 'numeric'],
      'items.*.sizes' => ['bail', 'required', 'array'],
    ], [
      'supplier_id' => 'Provide the supplier.',
      'items.required' => 'Provide the purchase order items.',
      'items.*.quantity.*' => 'Provide the item quantity.',
      'items.*.price.*' => 'Provide the item price.',
      'items.*.discount_rate.*' => 'Provide the discount rate.',
      'items.*.discounted_price.*' => 'Provide the discounted price.',
    ]);
  }

  public function store(Request $request, PurchaseOrderService $purchaseOrderService)
  {
    $validator = $this->puchaseOrderValidator($request);

    if ($validator->fails()) {
      throw new HttpResponseException(response()->json($validator->errors(), 422));
    }

    $purchaseOrder = $purchaseOrderService->createPurchaseOrder($validator->validated());

    return response()->json([
      'data' => new PurchaseOrderResource($purchaseOrder),
      'message' => 'The purchase order has been created.'
    ], 201);
  }
}
