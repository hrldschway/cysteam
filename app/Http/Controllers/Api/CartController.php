<?php

namespace App\Http\Controllers\Api;

use App\Models\Cart;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Traits\ValidatePosCart;
use App\Enums\CartModule;
use App\Enums\CartPaymentType;
use App\Enums\PosState;
use App\Enums\CartState;
use App\Models\CartItem;
use App\Traits\CompletePosCart;

class CartController extends Controller
{
	use ValidatePosCart, CompletePosCart;

    public function store(Request $request)
    {
		Log::info($request->data);

		$cart = $request->data;

		$newCart = new Cart();
		$newCart->user_id = 1;
		$newCart->customer_id = 2; // Todo: replace with default customer id.

		$salesDiscount = 0;
		foreach ($cart['sales']['discounts'] as $discount) {
			$salesDiscount += $discount['discount'];
			$newCart->discount = $salesDiscount;
			$newCart->sales_discount = $discount['sales_discount'] ?? 0;
			$newCart->is_sales_discount_percentage = $discount['is_percentage'] ?? 0;
		}

		$newCart->payment_type = ucfirst($cart['payment']['payment_type']);

		if ($newCart->payment_type == CartPaymentType::CHEQUE) {
			$newCart->bank = $cart['payment']['bank_name'];
			$newCart->cheque = $cart['payment']['check_number'];
			$newCart->cash = $cart['payment']['amount'];
		}

		if ($newCart->payment_type == CartPaymentType::CASH) {
			$newCart->cash = $cart['payment']['amount'];
			$newCart->change = $cart['payment']['change'];
		}

		$newCart->gross_amount = $cart['sales']['gross_amount']; // Non vatable
		$newCart->vat_amount = $cart['sales']['vat_amount'];
		$newCart->total_sales = $cart['sales']['total_sales'];

		$newCart->state = CartState::DRAFT;
		$newCart->pos_state = PosState::VALIDATION;
		$newCart->module = CartModule::POS_APP;

		$newCart->save();

		foreach ($cart['items'] as $item) {
			$cartItem = new CartItem();
			$cartItem->cart_id = $newCart->id;
			$cartItem->item_id = $item['id'];
			$cartItem->quantity = $item['quantity'];
			$cartItem->price = $item['price'];
			$cartItem->item_discount = $item['item_discount']; // Todo: based on percentage or fixed
			$cartItem->is_item_discount_percentage = 0;
			$cartItem->discount = $item['item_discount']; // Todo: Computed discount
			$cartItem->save();
		}

		// Check for floating inventory
		$this->validateCart($newCart);

		// Complete cart transaction
		$this->completeCart($newCart);

		
		return response()->json([
			"status" =>"success"
		]); //Cart::create($request->all());
    }

	public function test()
    {
		return "test";
    }
}
