<?php

namespace App\Http\Controllers\api\V2;

use App\Enums\CartPaymentType;
use App\Http\Controllers\Controller;
use App\Http\Resources\v2\CartResource;
use App\Models\Cart;
use App\Rules\CartReferenceNumber;
use App\Services\Checkout\CartProcessingService;
use App\Services\Database\QueryReplayService;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{
  private function cartValidator(Request $request)
  {
    return Validator::make($request->all(), [
      'customer_id' => ['bail', 'nullable', 'exists:customers,id'],
      'reference_number' => ['bail', 'required', 'string', new CartReferenceNumber($request->user()->id)],
      'payment' => ['bail', 'required', 'array'],
      'payment.amount' => ['bail', 'required', 'numeric', 'min:0'],
      'payment.change' => ['bail', 'required', 'numeric', 'min:0'],
      'payment.payment_type' => ['bail', 'required', new EnumValue(CartPaymentType::class)],
      'sales' => ['bail', 'required', 'array'],
      'sales.gross_amount' => ['bail', 'required', 'numeric', 'min:0'],
      'sales.total_sales' => ['bail', 'required', 'numeric', 'min:0'],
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
      'receipt_date' => ['bail', 'required', 'date_format:Y-m-d H:i:s'],
    ]);
  }

  public function store(Request $request, CartProcessingService $cartProcessingService)
  {
    $validator = $this->cartValidator($request);

    if ($validator->fails()) {
      return response()->json($validator->errors(), 422);
    }

    $cart = $cartProcessingService->process(array_merge($validator->validated(), [
      'user_id' => $request->user()->id,
      'business_code' => $request->user()->business_code,
    ]));

    return response()->json([
      'message' => 'The cart has been created.',
      'cart' => new CartResource($cart)
    ], 201);
  }

  public function syncCart(Request $request, QueryReplayService $queryReplayService)
  {
    $validator = Validator::make($request->all(), [
      'queries' => ['bail', 'required', 'array'],
    ]);

    if ($validator->fails()) {
      return response()->json($validator->errors(), 422);
    }

    try {
      $queryReplayService->replay($validator->validated()['queries']);
      return response()->json([
        'message' => 'The cart has been synced.'
      ], 200);
    } catch (\Exception $e) {
      return response()->json([
        'message' => 'Failed to sync cart.',
        'error' => $e->getMessage()
      ], 500);
    }
  }

  public function show(Cart $cart)
  {
    return response()->json([
      'message' => 'The cart has been retrieved.',
      'cart' => new CartResource($cart)
    ], 200);
  }
}
