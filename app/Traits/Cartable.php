<?php

namespace App\Traits;

use App\Enums\CartPaymentType;
use App\Enums\CartState;
use App\Enums\CostingMethod;
use App\Enums\GeneralInventoryType;
use App\Enums\PaymentTerms;
use App\Models\Booking;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Collection;
use App\Traits\GeneralInventorable;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Traits\WalletTrait;
use App\Enums\WalletTransactionType;

trait Cartable
{
    use GeneralInventorable, WalletTrait;
    
    protected function generateReferenceNumber(Booking $booking)
    {
        $cartId = object_get($booking->cart, 'id', false);
        if(!$cartId) {
            $cart = Cart::latest()->first();
            $cartId = $cart ? ($cart->id + 1) : 1;
        }
        return date('Y-m-d') . '-' . $cartId;
    }

    public function convertBookingToCart(Booking $booking, $transactionType = CartPaymentType::CASH, $cash = 0, $bank = null, $cheque = null, $selectedWallet = false, $useWalletAmount = 0)
    {
        $cash = round($cash, 2);

        $isInsufficient = (round($cash, 2) - round($booking->sales_discount_price, 2) < 0) 
            ? true : false;

        if($transactionType == CartPaymentType::CASH && $isInsufficient) {
            return 'Insufficient cash.';
        }

        $cart = $booking->cart;
        !$cart && $cart = new Cart();
        $cart->user_id = auth()->user()->id;
        $cart->customer_id = $booking->customer_id;
        $cart->trucking_id = $booking->trucking_id;
        $cart->salesman_id = $booking->salesman_id;
        $cart->booking_id = $booking->id;
        $cart->payment_type = ($transactionType == CartPaymentType::CASH 
            || $transactionType == CartPaymentType::CHEQUE) 
            ? CartPaymentType::CASH : $transactionType;
        $cart->cash = $cash;
        $cart->change = ($transactionType == CartPaymentType::CASH 
            || $transactionType == CartPaymentType::CHEQUE) 
            ? $cash - $booking->sales_discount_price : null;
        $cart->total_item_discount = $booking->item_discount_amount;
        $cart->discount = $booking->sales_discount_amount;
        $cart->gross_amount = $booking->gross_amount;
        $cart->vatable_sales = $booking->vatable_sales;
        $cart->vat_amount = $booking->vat_amount;
        $cart->total_sales = round($booking->sales_discount_price, 2);
        $cart->state = CartState::COMPLETED();
        $cart->reference_number = $this->generateReferenceNumber($booking);
        $cart->is_paid = ($transactionType == CartPaymentType::CASH) ? true : false;
        $cart->bank = ($transactionType == CartPaymentType::CHEQUE) ? $bank : null;
        $cart->cheque = ($transactionType == CartPaymentType::CHEQUE) ? $cheque : null;

        if ($booking->description) {
            $cart->description = $booking->description;
        }

        if ($booking->dr_number) {
            $cart->dr_number = $booking->dr_number;
        }

        if ($booking->si_number) {
            $cart->si_number = $booking->si_number;
        }

        if ($booking->due_date_at) {
            $cart->due_date_at = $booking->due_date_at;
        }

        $cart->save();
        
        foreach($booking->bookingItems as $bookingItem)
        {
            $cartItem = $bookingItem->cartItem;
            !$cartItem && $cartItem = new CartItem();
            $cartItem->cart_id = $cart->id;
            $cartItem->item_id = $bookingItem->item_id;
            $cartItem->booking_item_id = $bookingItem->id;
            $cartItem->quantity = $bookingItem->served_quantity;
            $cartItem->price = $bookingItem->price;
            $cartItem->discount = $bookingItem->total_discount;
            $cartItem->save();

            foreach($bookingItem->served_quantity_sizes as $size) {
                $cartItem->sizes()->attach($size, ['total' => $size->pivot_total]);
            }
        }

        $booking->is_done = true;
        $booking->save();

        if ($selectedWallet) {
            // There is no amount field but Wallet is expecting it in transaction so we will append amount field to pass
            $this->transaction($cart, $cart->customer, WalletTransactionType::LESS(), $useWalletAmount);
        }

        return $cart;
    }

    public function assignCartItemInventories($cart)
    {
        if(get_class($cart) === Cart::class) {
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
                        return $cartItem->item->name . ' quantity is 0. Consider removing the item.';
                    }
    
                    if ($inventories->sum('quantity') <= 0) {
                        return $cartItem->item->name . ' is currently out of stock.';
                    }
    
                    $quantity = $cartItem->quantity;
                    $cartItem->inventories()->detach();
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

                    $totalCartItemGrossProfit += $cartItem->bookingItem->served_quantity_total_price - $totalCartItemCostOfSales;
                    $totalCartItemCost = $totalCartItemCostOfSales / $totalCartItemInventoryCount;
                    $cartItem->gross_profit = $totalCartItemGrossProfit;
                    $cartItem->cost_of_sales = $totalCartItemCostOfSales;
                    $cartItem->cost = $totalCartItemCost;
                    $cartItem->save();

                    $totalCartCostOfSales += $totalCartItemCostOfSales;
                    $totalCartGrossProfit += $totalCartItemGrossProfit;
                }
                $cart->gross_profit = $totalCartGrossProfit;
                $cart->cost_of_sales = $totalCartCostOfSales;
                $cart->save();
            });
        } else {
            return 'Select a valid cart.';
        }
    }

    public function addToCollection($cart)
    {
        if(get_class($cart) === Cart::class) {
            if ($cart->payment_type == CartPaymentType::CREDIT()) {
                $collection = new Collection();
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
        } else {
            return 'Select a valid cart.';
        }
    }
}