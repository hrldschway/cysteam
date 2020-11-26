<?php

namespace App\Http\Controllers;

use App\Enums\CartItemState;
use App\Enums\CartPaymentType;
use App\Enums\CartState;
use App\Enums\CostingMethod;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Customer;
use App\Models\Label;
use App\Models\Medicine;
use App\Traits\ItemAdjustmentTrait;
use App\Traits\ComputeSaleTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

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
        // TODO: need to fix the label
        $label = ucwords(str_replace('-', ' ', $request->label));

        $label = Label::all();

        $medicines = Medicine::searchMedicines($request->searchMedicine, $label)->paginate(15);

        $basket = $this->basket($request);

        $cart = $basket['cart'];

        $customers = $basket['customers'];

        $draftCarts = Cart::where('state', CartState::DRAFT)
                    ->where('user_id', $request->user()->id)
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
        foreach ($cart->cartItems as $cartItem) {
            if ($cartItem->medicine->costing_method == CostingMethod::FIFO) {
                $inventories = $cartItem->medicine->inventories->sortBy('created_at');
            } else {
                $inventories = $cartItem->medicine->inventories->sortByDesc('created_at');
            }

            $quantity = $cartItem->quantity;

            foreach ($inventories as $inventory) {
                if ($inventory->quantity >= $quantity) {
                    $cartItem->inventories()->attach($inventory, ["quantity" => $quantity]);
                    $quantityToUseInGrossProfit = $quantity;
                    $removeQuantity = $inventory->quantity - $quantity;
                    $quantity = 0;
                } else {
                    $cartItem->inventories()->attach($inventory, ["quantity" => $inventory->quantity]);
                    $removeQuantity = 0;
                    $quantityToUseInGrossProfit = $inventory->quantity;
                    $quantity = $quantity - $inventory->quantity;
                }

                $inventory->quantity = $removeQuantity;
                $inventory->save();

                if ($quantity === 0) {
                    continue;
                }
            }
        }

        $this->computeSales($request, $cart);

        return response()->json(['message' => 'success']);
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

        if (!$cartItem) {
            $cartItem = new CartItem;
            $cartItem->cart()->associate($cart)->medicine()->associate($medicine);
        }

        $cartItem->quantity = $cartItem->quantity + 1;
        $cartItem->price = $medicine->item_price;
        $cartItem->save();

        $request->cart_id = $cart->id;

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
        $customers = Customer::all();

        if ($request->cart_id) {
            $cart = Cart::with(['cartItems.medicine'])->where('user_id', $request->user()->id)
                ->where('id', $request->cart_id)
                ->where('state', CartState::DRAFT)->first();
        }else{
            $cart = Cart::with(['cartItems.medicine'])->where('user_id', $request->user()->id)
                ->where('customer_id', null)->first();
        }

        if (!$cart) {
            $cart = new Cart;
            $cart->user()->associate($request->user())->save();
        }

        return [
            'cart' => $cart,
            'customers' => $customers
        ];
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
