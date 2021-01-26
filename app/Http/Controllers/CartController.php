<?php

namespace App\Http\Controllers;

use App\Enums\CartItemState;
use App\Enums\CartState;
use App\Enums\CostingMethod;
use App\Models\Brand;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Customer;
use App\Models\Label;
use App\Models\Medicine;
use App\Traits\ItemAdjustmentTrait;
use App\Traits\ComputeSaleTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Enums\CartPaymentType;

class CartController extends Controller
{
    use ItemAdjustmentTrait, ComputeSaleTrait;

    /**
     * Show the overview of POS.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string $label
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $customers = Customer::all();

        $cart = $this->basket($request);

        $draftCarts = Cart::where('state', CartState::DRAFT)
                    ->where('user_id', $request->user()->id)
                    ->where('customer_id', '<>', null)
                    ->where('id', '<>', $cart['id'])
                    ->get();

        return view('cart.index', compact('cart', 'customers', 'draftCarts'));
    }

    /**
     * Checkout the current cart with cart items.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Cart $cart
     * @return \Illuminate\Http\Response
     */
    public function checkout(Request $request, Cart $cart)
    {
        $vatable_sales = 0;

        foreach ($cart->cartItems as $cartItem) {
            $vatable_sales = $vatable_sales + ($cartItem->quantity * str_replace(',', '', $cartItem->medicine->item_price));
        }

        $total_sales = $vatable_sales;

        if (env('VATABLE', 1) == 1) {
            $total_sales = $vatable_sales + ($vatable_sales * 0.12);
        }

        $payable = ($total_sales + $cart->delivery_charge) - $cart->discount;

        return view('cart.checkout', compact('cart', 'payable'));
    }

    /**
     * Charge the cart with cart items to the customer.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Cart $cart
     * @return \Illuminate\Http\Response
     */
    public function charge(Request $request, Cart $cart)
    {
        if ($request->payment_type == CartPaymentType::CASH() && $request->payable > $request->cash ) {
            return response()->json(['status' => 'error', 'message' => 'Cash must greater than or equal to payable.']);
        }

        foreach ($cart->cartItems as $cartItem) {
            if ($cartItem->medicine->costing_method == CostingMethod::FIFO) {
                $inventories = $cartItem->medicine->inventories->sortBy('purchase_date');
            } else {
                $inventories = $cartItem->medicine->inventories->sortByDesc('purchase_date');
            }

            $quantity = $cartItem->quantity;

            foreach ($inventories as $inventory) {
                if ($inventory->quantity >= $quantity) {
                    $cartItem->inventories()->attach($inventory, ["quantity" => $quantity]);
                    $removeQuantity = $inventory->quantity - $quantity;
                    $quantity = 0;
                } else {
                    $cartItem->inventories()->attach($inventory, ["quantity" => $inventory->quantity]);
                    $removeQuantity = 0;
                    $quantity = $quantity - $inventory->quantity;
                }

                $inventory->quantity = $removeQuantity;
                $inventory->save();

                if ($quantity === 0) {
                    continue;
                }
            }
        }

         if (!$this->computeSales($request, $cart)) {
             
         }

        return response()->json(['status' => 'success', 'message' => 'success', 'cartId' => $cart->id]);
    }

    /**
     * Add the medicine as cart item to cart.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Medicine $medicine
     * @return \Illuminate\Http\Response
     */
    public function addToCart(Request $request, Cart $cart, Medicine $medicine)
    {
        $cartItem = CartItem::where('cart_id', $cart->id)->where('medicine_id', $medicine->id)->first();

        $productAvailable = false;

        if (!$cartItem) {
            $cartItem = new CartItem;
            $cartItem->cart()->associate($cart)->medicine()->associate($medicine);
            $cartItem->price = $medicine->item_price;
        }

        if ($request->state == 'increase') {
            if ($medicine->inventories->sum('quantity') > $cartItem->quantity) {
                $cartItem->quantity += 1;
                $productAvailable = true;
                $cartItem->save();
            }
        }

        if ($request->state == 'decrease') {
            if ($cartItem->quantity > 0) {
                $cartItem->quantity -= 1;
                $productAvailable = true;
                $cartItem->save();
            }
        }

        if ($request->state == 'manual') {
            if ($medicine->inventories->sum('quantity') >= $request->qty) {
                $cartItem->quantity = $request->qty;
                $productAvailable = true;
                $cartItem->save();
            }
        }

        $request->cart_id = $cart->id;

        $cart = $this->basket($request);

        return view('cart.basket', compact('cart', 'medicine', 'productAvailable'));
    }

    /**
     * Update the cart items of cart.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function updateBasket(Request $request)
    {
        $cart = $this->basket($request);

        return view('cart.basket', compact('cart'));
    }

    /**
     * Remove cart item from cart.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CartItem $cartItem
     * @return \Illuminate\Http\Response
     */
    public function removeItem(Request $request, CartItem $cartItem)
    {
        $cartItem->delete();

        $cart = $this->basket($request);

        return view('cart.basket', compact('cart'));
    }

    public function removeDraftCart(Request $request, Cart $cart)
    {
        $cart->delete();

        return redirect()->route('pos.index')->withStatus('Basket was deleted!');
    }

    /**
     * Discount to be deducted to checkout.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Cart $cart
     * @return \Illuminate\Http\Response
     */
    public function addDiscount(Request $request, Cart $cart)
    {
        Validator::make($request->all(), [
            'title' => 'required|numeric|between:0,999999.99'
        ]);

        $cart->discount = $request->discount;
        $cart->save();

        return $request->discount;
    }

    public function deliveryCharge(Request $request, Cart $cart)
    {
        Validator::make($request->all(), [
            'title' => 'required|numeric|between:0,999999.99'
        ]);

        $cart->delivery_charge = $request->deliveryCharge;
        $cart->save();

        return $request->deliveryCharge;
    }

    /**
     * Associate a customer to cart.
     *
     * @param  \App\Models\Cart $cart
     * @param  \App\Models\Customer $customer
     * @return object $customer
     */
    public function addCustomer(Cart $cart, Customer $customer, Request $request)
    {
        if ($request->attach === "1") {

            $cart->customer()->associate($customer);

            $cart->save();
            return $customer;
        }

        $cart->customer_id = null;

        $cart->save();

        return $customer;
    }

    /**
     * Search the cart.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Cart $cart
     * @return \Illuminate\Http\Response
     */
    public function searchReference(Request $request)
    {
        $cart = Cart::where('reference_number', $request->reference_number)->first();

        if (!$cart) {
            return back()->with('error','Reference number "'.$request->reference_number.'" dos not exist.');
        }

        return redirect()->route('reports.receiptDetail', $cart->id);
    }

    public function details(Cart $cart)
    {
        return view('cart.details', compact('cart'));
    }

    /**
     * Search the cart.
     *
     * @param  \App\Models\Cart $cart
     * @return \Illuminate\Http\Response
     */
    public function adjustment(Cart $cart, CartItem $cartItem)
    {
        $cartItemStates = array_values(CartItemState::asArray());
        return view('cart.adjustment', compact('cart', 'cartItem', 'cartItemStates'));
    }

    /**
     * Adjust the item from cart item and inventory models.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \App\Models\Cart $cart
     * @param  \App\Models\CartItem $cartItem
     * @return void
     */
    public function adjustItem(Request $request, Cart $cart, CartItem $cartItem)
    {
        $this->adjust($request, $cartItem->inventories, $cartItem);

        $this->computeSales($request, $cart);

        return redirect()->route('cart.details', $cart->id)->withStatus('The items was adjusted successfully!');
    }

    /**
     * The current basket of cart.
     *
     * @param  \Illuminate\Http\Request $request
     * @return array ['cart', 'customer']
     */
    private function basket($request)
    {
        if ($request->cart_id) {
            $cart = Cart::with(['cartItems.medicine'])
                ->where('user_id', $request->user()->id)
                ->where('id', $request->cart_id)
                ->where('state', CartState::DRAFT)
                ->first();
        }else{
            $cart = Cart::with(['cartItems.medicine'])
                ->where('user_id', $request->user()->id)
                ->where('customer_id', null)
                ->where('state', CartState::DRAFT)
                ->first();
        }

        if (!$cart) {
            $cart = new Cart;
            $cart->user()->associate($request->user())->save();
        }

        return $cart;
    }

    /**
     * Generate a unique reference number.
     *
     * @param  int    $cartId
     * @return string $referenceNumber
     */
    private function referenceNumber($cartId)
    {
        return date('Y-m-d') . '-' . $cartId;
    }

}
