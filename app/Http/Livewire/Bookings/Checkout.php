<?php

namespace App\Http\Livewire\Bookings;

use App\Enums\CartState;
use App\Enums\CartPaymentType;
use App\Models\Booking;
use App\Models\Cart;
use Livewire\Component;

class Checkout extends Component
{
    public $bookingId;

    public $grossAmount;

    public $itemDiscountAmount;

    public $vatableSales;
    
    public $vatAmount;

    public $totalSales;

    public $salesDiscountAmount;

    public $totalPriceWithSalesDiscount;
    
    public $cash;

    public $change = 0;
    
    private function referenceNumber()
    {
        $cart = Cart::latest()->first();
        $cartId = object_get($cart, 'id', 1) + 1;
        return date('Y-m-d') . '-' . $cartId;
    }

    protected function assignCartItemInventories()
    {
        foreach ($cart->cartItems as $cartItem) {
            if ($cartItem->item->costing_method == CostingMethod::FIFO) {
                $inventories = $cartItem->item->inventories->sortBy('purchase_date');
            } else {
                $inventories = $cartItem->item->inventories->sortByDesc('purchase_date');
            }

            if ($cartItem->quantity <= 0) {
                return response()->json(['status' => 'error', 'message' => $cartItem->item->name . ' quantity is 0. Please consider removing the item.']);
            }

            if ($inventories->sum('quantity') <= 0) {
                return response()->json(['status' => 'error', 'message' => $cartItem->item->name . ' is now out of stock.']);
            }

            $quantity = $cartItem->quantity;

            $cartItem->inventories()->detach(); // make sure to remove all pivot data

            DB::transaction(function () use ($cartItem, $inventories, $quantity) {
                foreach ($inventories as $inventory) {
                    if ($inventory->quantity >= $quantity) {
                        $pivotQty = $quantity;
                        $removeQuantity = $inventory->quantity - $quantity;
                        $quantity = 0;
                    } else {
                        $pivotQty = $inventory->quantity;
                        $removeQuantity = 0;
                        $quantity = $quantity - $inventory->quantity;
                    }

                    if ($pivotQty > 0) {
                        $cartItem->inventories()->attach($inventory, ["quantity" => $pivotQty]);
                    }
                    
                    $inventory->quantity = $removeQuantity;
                    $inventory->save();

                    if ($quantity === 0) {
                        continue;
                    }
                }
                
                $this->generateGeneralInventory($cartItem, GeneralInventoryType::getValue('CREDIT'));
            });
     
        }
    }

    protected function rules()
    {
        return [
            'cash' => ['required', 'numeric', 'min:0', 'gte:' . $this->totalPriceWithSalesDiscount],
        ];
    }

    protected function messages()
    {
        return [
            'cash.gte' => 'Insufficient cash.',
        ];
    }

    public function updatedCash($value)
    {
        $this->change = $value - $this->totalPriceWithSalesDiscount;
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function checkout()
    {
        $this->validate();

        $booking = Booking::find($this->bookingId);

        $cart = new Cart();
        $booking->cart && $cart = $booking->cart;
        $cart->user_id = auth()->user()->id;
        $cart->customer_id = $booking->customer_id;
        $cart->booking_id = $booking->id;
        $cart->payment_type = CartPaymentType::CASH();
        $cart->cash = $this->cash;
        $cart->change = $this->change;
        $cart->discount = $this->salesDiscountAmount;
        $cart->gross_amount = $this->grossAmount;
        $cart->vatable_sales = $this->vatableSales;
        $cart->vat_amount = $this->vatAmount;
        $cart->total_sales = $this->totalPriceWithSalesDiscount;
        $cart->state = CartState::COMPLETED();
        $cart->reference_number = $this->referenceNumber();
        $cart->net_amount = $this->grossAmount - ($this->itemDiscountAmount + $this->salesDiscountAmount);
        $cart->save();

        foreach($booking->bookingItems as $bookingItem)
        {
            $cartItem = $bookingItem->cartItem;
            !$cartItem && new CartItem();
            $cartItem->cart_id = $cart->id;
            $cartItem->item_id = $bookingItem->item_id;
            $cartItem->quantity = $bookingItem->served_quantity;
        }
    }

    public function mount($booking)
    {
        $this->bookingId = $booking;
        $booking = Booking::find($this->bookingId);
        if($booking) {
            $this->grossAmount = $booking->gross_amount;
            $this->totalSales = $booking->total_payment;
            $this->totalPriceWithSalesDiscount = $booking->sales_discount_price;
            $this->salesDiscountAmount = $booking->sales_discount_amount;
            $this->vatableSales = $booking->vatable_sales;
            $this->vatAmount = $booking->vatAmount;
            $this->itemDiscountAmount = $booking->item_discount;
        }
    }

    public function render()
    {
        $booking = Booking::find($this->bookingId);

        return view('livewire.bookings.checkout', compact('booking'));
    }
}
