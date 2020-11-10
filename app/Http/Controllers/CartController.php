<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Enums\CartState;
use App\Enums\CartPaymentType;
use App\Models\Label;
use App\Models\Medicine;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Facades\Validator;
use App\Models\Customer;
use App\Enums\CostingMethod;
use Illuminate\Support\Str;

class CartController extends Controller
{

    public function __construct(Request $request)
    {
        $request->customer = $request->customer == "null" ? null : $request->customer;
    }
    /**
     * Show the overview of POS.
     * 
     * @param  \Illuminate\Http\Request  $request
     * @param  string $label
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // $label = ucwords(str_replace('-', ' ', $request->label));

        $label = Label::all();

        $medicines = Medicine::searchMedicines($request->searchMedicine, $label)->paginate(15);

        $basket = $this->basket($request);

        $cart = $basket['cart'];

        $customers = $basket['customers'];

        $draftCarts = Cart::where('state', CartState::DRAFT)
                    ->where('customer_id', '<>', null)
                    ->where('id', '<>', $cart->id)
                    ->get();

        return view('cart.index', compact('medicines', 'cart', 'customers', 'label', 'draftCarts'));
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

        $gross_sales = $vatable_sales + ($vatable_sales * 0.12);
        $vatable_sales = $vatable_sales;
        $vat_amount = $vatable_sales * 0.12;

        return response()->json([
            'cart' => $cart,
            'gross_sales' => $gross_sales,
            'vatable_sales' => $vatable_sales,
            'vat_amount' => $vat_amount,
            "payable" =>  $gross_sales - $cart->discount
            ]);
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
        $vatable_sales = 0;
        foreach ($cart->cartItems as $cartItem) {

            $vatable_sales = $vatable_sales + ($cartItem->quantity * $cartItem->medicine->item_price);

            if ($cartItem->medicine->costing_method == CostingMethod::FIFO) {
                $inventories = $cartItem->medicine->inventories->sortBy('created_at');
            } else {
                $inventories = $cartItem->medicine->inventories->sortByDesc('created_at');
            }

            $quantity = $cartItem->quantity;

            foreach ($inventories as $inventory) {
                if ($inventory->quantity >= $quantity) {
                    $removeQuantity = $inventory->quantity - $quantity;
                    $quantity = 0;
                } else {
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

        $cart->gross_sales = $vatable_sales + ($vatable_sales * 0.12);
        $cart->vatable_sales = $vatable_sales;
        $cart->vat_amount = $vatable_sales * 0.12;
        $cart->cash = $request->cash;
        $cart->change = $request->cash - $cart->gross_sales;
        $cart->payment_type = $request->payment_type;
        $cart->state = CartState::COMPLETED;

        $cart->save();

        return response()->json([
            'message' => 'success'
            ]);
    }

    /**
     * Add the medicine as cart item to cart.
     * 
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Medicine $medicine
     * @return \Illuminate\Http\Response
     */
    public function addToCart(Request $request, Medicine $medicine)
    {
        
        $cart = Cart::where('user_id', $request->user()->id)
            ->where('customer_id', $request->customer)
            ->where('state', CartState::DRAFT)->first();

        if (!$cart) {
            $trucking_id = Str::upper(Str::random(10));

            $cart = new Cart;
            $cart->trucking_id = $trucking_id;
            $cart->user()->associate($request->user())->save();
        }

        $cartItem = CartItem::where('cart_id', $cart->id)->where('medicine_id', $medicine->id)->first();

        if (!$cartItem) {
            $cartItem = new CartItem;
            $cartItem->cart()->associate($cart)->medicine()->associate($medicine);
        }

        $cartItem->quantity = $cartItem->quantity + 1;
        $cartItem->save();

        $basket = $this->basket($request);
        $cart = $basket['cart'];
        $customers = $basket['customers'];

        return view('cart.basket', compact('cart', 'customers'));
    }

    /**
     * Cart item of cart.
     * 
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\CartItem $cartItem
     * @return object $cartItem
     */
    public function cartItem(CartItem $cartItem, Request $request)
    {
        $cartItem->quantity = $request->qty;
        $cartItem->save();

        return $cartItem;
    }

    /**
     * Update the cart items of cart.
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function updateBasket(Request $request)
    {
        $basket = $this->basket($request);
        $cart = $basket['cart'];
        $customers = $basket['customers'];

        return view('cart.basket', compact('cart', 'customers'));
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

        $basket = $this->basket($request);
        $cart = $basket['cart'];
        $customers = $basket['customers'];

        return view('cart.basket', compact('cart', 'customers'));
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

    /**
     * Associate a customer to cart.
     * 
     * @param  \App\Models\Cart $cart
     * @param  \App\Models\Customer $customer
     * @return object $customer
     */
    public function addCustomer(Cart $cart, Customer $customer)
    {
        $cart->customer()->associate($customer);
        $cart->save();

        return $customer;
    }

    /**
     * The current basket of cart.
     * 
     * @param  \Illuminate\Http\Request $request
     * @return array ['cart', 'customer']
     */
    private function basket($request)
    {
        $customers = Customer::all();
        
        // TODO: refactor this in future
        if ($request->cart) {
            $cart = Cart::with(['cartItems.medicine'])->where('user_id', $request->user()->id)
                ->where('id', $request->cart)
                ->where('state', CartState::DRAFT)->first();
        }else if ($request->customer) {
            $cart = Cart::with(['cartItems.medicine'])->where('user_id', $request->user()->id)
                ->where('customer', $request->customer)
                ->where('state', CartState::DRAFT)->first();
        }else{
            $cart = Cart::with(['cartItems.medicine'])->where('user_id', $request->user()->id)
                ->where('customer_id', null)
                ->where('state', CartState::DRAFT)->first();
        }
        

        if (!$cart) {
            $trucking_id = Str::upper(Str::random(10));

            while(Cart::where('trucking_id', $trucking_id)->get()->isEmpty()) {
                $cart = new Cart;
                $cart->trucking_id = $trucking_id;
                $cart->user()->associate($request->user())->save();
            }
        }

        return [
            'cart' => $cart,
            'customers' => $customers
        ];
    }
}
