<?php

namespace App\Http\Controllers\api\V2;

use App\Enums\CartPaymentType;
use App\Enums\CartState;
use App\Http\Controllers\Controller;
use App\Rules\CartReferenceNumber;
use App\Services\Checkout\CartProcessingService;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
  private function cartValidator(Request $request)
  {
    return Validator::make($request->all(), [
      'state' => ['bail', 'required', new EnumValue(CartState::class)],
      'reference_number' => ['bail', 'required', 'string', new CartReferenceNumber($request->user()->id)],
      'payment' => ['bail', 'required', 'array'],
      'payment.amount' => ['bail', 'required', 'numeric', 'min:0'],
      'payment.change' => ['bail', 'required', 'numeric', 'min:0'],
      'payment.payment_type' => ['bail', 'required', new EnumValue(CartPaymentType::class)],
      'sales' => ['bail', 'required', 'array'],
      'sales.gross_amount' => ['bail', 'required', 'numeric', 'min:0'],
      'sales.total_sales' => ['bail', 'required', 'numeric', 'min:0'],
      'created_at' => ['bail', 'required', 'date'],
      'items' => ['bail', 'required', 'array'],
      'items.*.id' => ['bail', 'required', 'exists:items,id'],
      'items.*.name' => ['bail', 'required', 'string'],
      'items.*.gross_price' => ['bail', 'required', 'numeric', 'min:0'],
      'items.*.quantity' => ['bail', 'required', 'numeric', 'min:1'],
      'items.*.sizes' => ['bail', 'nullable', 'array'],
      'items.*.sizes.*.id' => ['bail', 'required', 'exists:sizes,id'],
      'items.*.sizes.*.name' => ['bail', 'required', 'string'],
      'items.*.sizes.*.unit_of_measurement' => ['bail', 'required', 'string'],
      'items.*.sizes.*.size_quantity' => ['bail', 'required', 'numeric', 'min:1'],
      'items.*.sizes.*.quantity' => ['bail', 'required', 'numeric', 'min:1'],
      'url' => ['bail', 'required', 'url'],
      'receipt_date' => ['bail', 'required', 'date_format:Y-m-d'],
    ]);
  }

  public function store(Request $request, CartProcessingService $cartProcessingService)
  {
    $validator = $this->cartValidator($request);

    if ($validator->fails()) {
      return response()->json($validator->errors(), 422);
    }

    $cartProcessingService->process(array_merge($validator->validated(), [
      'user_id' => $request->user()->id,
      'business_code' => $request->user()->business_code,
    ]));
  }
}
