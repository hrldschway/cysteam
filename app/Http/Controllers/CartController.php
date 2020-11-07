<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Enums\CartState;
use App\Models\Label;
use App\Models\Medicine;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Facades\Validator;
use App\Models\Customer;
use App\Enums\CostingMethod;

class CartController extends Controller
{
    public function index(Request $request, $label = 'All')
    {
        $label = ucwords(str_replace('-', ' ', $label));

        $label = Label::whereName($label)->pluck('name')->toArray()[0] ?? 'All';

        $medicines = Medicine::searchMedicines($request->searchMedicine, $label)->paginate(15);

        $basket = $this->basket($request);

        $cart = $basket['cart'];

        $customers = $basket['customers'];

        return view('cart.index', compact('medicines', 'cart', 'customers', 'label'));
    }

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
            'vat_amount' => $vat_amount
            ]);
    }

    public function charge(Request $request, Cart $cart)
    {
        $vatable_sales = 0;
        foreach ($cart->cartItems as $cartItem) {

            $vatable_sales = $vatable_sales + ($cartItem->quantity * $cartItem->medicine->item_price);

            if ($cartItem->medicine->costing_method == CostingMethod::FIFO) {
                $inventories = $cartItem->medicine->inventories->sortBy('created_at');
            }else{
                $inventories = $cartItem->medicine->inventories->sortByDesc('created_at');
            }

            $quantity = $cartItem->quantity;

            foreach ($inventories as $inventory) {
                if ($inventory->quantity >= $quantity) {
                    $removeQuantity = $inventory->quantity - $quantity;
                    $quantity = 0;
                }else{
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

    public function addToCart(Request $request, Medicine $medicine)
    {
        $cart = Cart::where('user_id', $request->user()->id)->where('state', CartState::DRAFT)->first();
        if (!$cart) {
            $cart = new Cart;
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

    public function cartItem(CartItem $cartItem, Request $request)
    {
        $cartItem->quantity = $request->qty;
        $cartItem->save();

        return $cartItem;
    }

    public function updateBasket(Request $request)
    {
        $basket = $this->basket($request);
        $cart = $basket['cart'];
        $customers = $basket['customers'];

        return view('cart.basket', compact('cart', 'customers'));
    }

    public function removeItem(Request $request, CartItem $cartItem)
    {
        $cartItem->delete();

        $basket = $this->basket($request);
        $cart = $basket['cart'];
        $customers = $basket['customers'];

        return view('cart.basket', compact('cart', 'customers'));
    }

    public function addDiscount(Request $request, Cart $cart)
    {
        Validator::make($request->all(), [
            'title' => 'required|numeric|between:0,999999.99'
        ]);

        $cart->discount = $request->discount;
        $cart->save();

        return $request->discount;
    }

    public function addCustomer(Cart $cart, Customer $customer)
    {
        $cart->customer()->associate($customer);
        $cart->save();

        return $customer;
    }

    private function basket($request)
    {
        $customers = Customer::all();

        $cart = Cart::with(['cartItems.medicine'])->where('user_id', $request->user()->id)->where('state', CartState::DRAFT)->first();

        if (!$cart) {
            $cart = new Cart;
            $cart->user()->associate($request->user())->save();
        }

        return [
            'cart' => $cart,
            'customers' => $customers
        ];
    }
}
