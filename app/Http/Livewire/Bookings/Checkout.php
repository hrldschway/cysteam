<?php

namespace App\Http\Livewire\Bookings;

use App\Enums\CartState;
use App\Enums\CartPaymentType;
use App\Enums\CostingMethod;
use App\Enums\GeneralInventoryType;
use App\Enums\PaymentTerms;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Collection;
use App\Traits\GeneralInventorable;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Checkout extends Component
{
    use GeneralInventorable;

    public $bookingId;

    public $grossAmount;

    public $itemDiscountAmount;

    public $vatableSales;
    
    public $vatAmount;

    public $totalSales;

    public $salesDiscountAmount;

    public $totalPriceWithSalesDiscount;
    
    public $cash = null;

    public $change = null;

    public $transactionType = CartPaymentType::CASH;

    public $sessionMessage = null;
    
    private function referenceNumber()
    {
        $cart = Booking::find($this->bookingId)->cart;
        !$cart && $cart = Cart::latest()->first()->id + 1;
        return date('Y-m-d') . '-' . $cart->id;
    }

    protected function assignCartItemInventories($cart)
    {        
        DB::transaction(function () use ($cart) {
            $totalCartGrossProfit = 0;
            $totalCartCostOfSales = 0;
            foreach ($cart->cartItems as $cartItem) {
                if ($cartItem->item->costing_method == CostingMethod::FIFO) {
                    $inventories = $cartItem->item->inventories->sortBy('purchase_date');
                } else {
                    $inventories = $cartItem->item->inventories->sortByDesc('purchase_date');
                }
                
                if ($cartItem->quantity <= 0) {
                    $this->sessionMessage = $cartItem->item->name . ' quantity is 0. Consider removing the item.';
                }

                if ($inventories->sum('quantity') <= 0) {
                    $this->sessionMessage = $cartItem->item->name . ' is currently out of stock.';
                }

                $quantity = $cartItem->quantity;

                $cartItem->inventories()->detach(); // make sure to remove all pivot data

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

                        $pivotQty > 0 && $cartItem->inventories()->attach($inventory, ["quantity" => $pivotQty]);
                        $inventory->quantity = $removeQuantity;
                        $inventory->save();

                        if ($quantity === 0) {
                            continue;
                        }
                    }
                    
                    $this->generateGeneralInventory($cartItem, GeneralInventoryType::getValue('CREDIT'));

                    $totalCartItemGrossProfit = 0;
                    $totalCartItemCostOfSales = 0;
                    $totalCartItemCost = 0;
                    $totalCartItemInventoryCount = 0;

                    foreach($cartItem->inventories as $inventory) {
                        $totalCartItemCostOfSales += $inventory->pivot->quantity * $inventory->purchase_price;
                        $totalCartItemInventoryCount += $inventory->pivot->quantity;
                    }
                    $totalCartItemGrossProfit += $cartItem->bookingItem->gross_amount - $totalCartItemCostOfSales;
                    $totalCartItemCost = $totalCartItemCostOfSales / $totalCartItemInventoryCount;
                    $cartItem->gross_profit = $totalCartItemGrossProfit;
                    $cartItem->cost_of_sales = $totalCartItemCostOfSales;
                    $cartItem->cost = $totalCartItemCost;
                    $cartItem->save();

                    $totalCartCostOfSales += $totalCartItemCostOfSales;
                    $totalCartGrossProfit += $totalCartItemGrossProfit;
            }
            $cart->gross_profit = $totalCartGrossProfit - ($cart->discount + $cart->booking->item_discount_amount);
            $cart->cost_of_sales = $totalCartCostOfSales;
            $cart->save();
        });

    }

    protected function addToCollection($cart)
    {
        if ($this->transactionType == CartPaymentType::CREDIT()) {
            $collection = new Collection;
            $cart->collection && $collection = $cart->collection;
            $collection->customer_id = $cart->customer_id;
            $collection->collect_id = $cart->id;
            $collection->collect_type = get_class($cart);

            switch (object_get($cart->customer, 'payment_terms', null)) {
                case PaymentTerms::EOM:
                    $cart->due_date_at = Carbon::now()->endOfMonth()->toDateString();
                    $collection->due_date_at = Carbon::now()->endOfMonth()->toDateString();
                    break;
                case PaymentTerms::NET_7:
                    $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(7)->toDateString();
                    $collection->due_date_at = Carbon::parse($cart->created_at)->addDays(7)->toDateString();
                    break;
                case PaymentTerms::NET_10:
                    $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(10)->toDateString();
                    $collection->due_date_at = Carbon::parse($cart->created_at)->addDays(10)->toDateString();
                    break;
                case PaymentTerms::NET_14:
                    $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(14)->toDateString();
                    $collection->due_date_at = Carbon::parse($cart->created_at)->addDays(14)->toDateString();
                    break;
                case PaymentTerms::NET_15:
                    $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(15)->toDateString();
                    $collection->due_date_at = Carbon::parse($cart->created_at)->addDays(15)->toDateString();
                    break;
                case PaymentTerms::NET_20:
                    $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(20)->toDateString();
                    $collection->due_date_at = Carbon::parse($cart->created_at)->addDays(20)->toDateString();
                    break;
                case PaymentTerms::NET_30:
                    $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(30)->toDateString();
                    $collection->due_date_at = Carbon::parse($cart->created_at)->addDays(30)->toDateString();
                    break;
                case PaymentTerms::NET_60:
                    $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(60)->toDateString();
                    $collection->due_date_at = Carbon::parse($cart->created_at)->addDays(60)->toDateString();
                    break;
                case PaymentTerms::NET_90:
                    $cart->due_date_at = Carbon::parse($cart->created_at)->addDays(90)->toDateString();
                    $collection->due_date_at = Carbon::parse($cart->created_at)->addDays(90)->toDateString();
                    break;
            }
            $cart->save();
            $collection->save();
        }
    }

    protected function rules()
    {
        return [
            'cash' => ['required', 'numeric', 'min:0', 'gte:' . $this->totalPriceWithSalesDiscount],
        ];
    }

    protected function prepareForValidation($attributes)
    {
        ($attributes['cash'] <= $this->totalPriceWithSalesDiscount) && $this->change = null;
        return $attributes;
    }

    protected function messages()
    {
        return [
            'cash.required' => 'Enter a valid cash amount.',
            'cash.min' => 'Enter a valid cash amount.',
            'cash.numeric' => 'Enter a valid cash amount.',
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
        $this->transactionType == CartPaymentType::CASH() && $this->validate();

        $booking = Booking::find($this->bookingId);
        $cart = $booking->cart;
        !$cart && $cart = new Cart();
        $cart->user_id = auth()->user()->id;
        $cart->customer_id = $booking->customer_id;
        $cart->booking_id = $booking->id;
        $cart->payment_type = $this->transactionType;
        $cart->cash = $this->cash;
        $cart->change = $this->change;
        $cart->discount = $this->salesDiscountAmount;
        $cart->gross_amount = $this->grossAmount;
        $cart->vatable_sales = $this->vatableSales;
        $cart->vat_amount = $this->vatAmount;
        $cart->total_sales = $this->totalPriceWithSalesDiscount;
        $cart->state = CartState::COMPLETED();
        $cart->reference_number = $this->referenceNumber();
        $cart->net_amount = $this->grossAmount - ($this->itemDiscountAmount 
            + $this->salesDiscountAmount);
        $cart->is_paid = ($this->transactionType == CartPaymentType::CASH) 
            ? true : false;
        $cart->save();
        
        foreach($booking->bookingItems as $bookingItem)
        {
            $booking = Booking::find($this->bookingId);
            $cart = object_get($booking, 'cart', null);
            $cartItem = $bookingItem->cartItem;
            !$cartItem && $cartItem = new CartItem();
            $cartItem->cart_id = $cart ? $cart->id : null;
            $cartItem->item_id = $bookingItem->item_id;
            $cartItem->booking_item_id = $bookingItem->id;
            $cartItem->quantity = $bookingItem->served_quantity;
            $cartItem->price = env('ITEM_DISCOUNT') 
                ? $bookingItem->price_with_tax : $bookingItem->price;
            $cartItem->discount = $bookingItem->discount_rate_amount;
            $cartItem->save();
        }

        $this->assignCartItemInventories($cart);

        $this->addToCollection($cart);

        session()->flash('message', 'The booking was successfully booked.');

        return redirect()->route('reports.receiptDetail', $cart->id);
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
