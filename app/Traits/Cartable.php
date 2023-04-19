<?php

namespace App\Traits;

use App\Enums\CartPaymentType;
use App\Enums\CartState;
use App\Enums\WalletTransactionType;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Customer;
use App\Models\PaymentAmountDetail;
use App\Models\PricingItem;
use App\Models\Trucking;
use App\Models\WalletTransaction;
use App\Traits\GeneralInventorable;
use App\Traits\WalletTrait;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

trait Cartable
{
    use CartItemInventorable;
    use GeneralInventorable;
    use WalletTrait;

    protected function generateReferenceNumber(Booking $booking)
    {
        $cartId = object_get($booking->cart, 'id', false);
        if(!$cartId) {
            $cart = Cart::latest()->first();
            $cartId = $cart ? ($cart->id + 1) : 1;
        }
        return date('Y-m-d') . '-' . $cartId;
    }

    public function convertBookingToCart(Booking $booking, $transactionType = CartPaymentType::CASH, $cash = 0, $bank = null, $cheque = null, $inputAmount = 0, $walletTransactions = [])
    {
        $cash = round($cash, 2);

        $isInsufficient = (round($cash, 2) - round($booking->sales_discount_price, 2) < 0)
            ? true : false;

        if ($transactionType == CartPaymentType::CASH && $isInsufficient) {
            return 'Insufficient cash.';
        }

        $cart = $booking->cart;
        !$cart && $cart = new Cart();
        $cart->user_id = auth()->user()->id;
        $cart->customer_id = $booking->customer_id;
        $cart->trucking_id = $booking->trucking_id;
        $cart->salesperson_id = $booking->salesperson_id;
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
        $cart->sales_discount = object_get($booking->customer->pricing, 'sales_discount', 0);
        $cart->is_sales_discount_percentage = object_get($booking->customer->pricing, 'is_percentage', 0);
        $cart->receipt_date = Carbon::parse(now())->timezone(auth()->user()->timezone)->format('Y-m-d H:i:s');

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

        if ($booking->receipt_date) {
            $cart->receipt_date = $booking->receipt_date;
        }

        if ($booking->delivery_date) {
            $cart->delivery_date = $booking->delivery_date;
        }

        if ($booking->shipping_method) {
            $cart->shipping_method = $booking->shipping_method;
        }

        if ($trucking = Trucking::find($booking->trucking_id)) {
            $trucking->salesperson_id = $booking->salesperson_id;
            $trucking->save();
        }

        $cart->save();

        $this->convertBookingItemToCartItem($booking, $cart);
        $booking->is_done = true;
        $booking->save();

        if (count($walletTransactions) > 0) {
            $walletTransactions = WalletTransaction::whereIn('id', $walletTransactions)->orderBy('amount')->get();

            $usedInputAmount = $inputAmount;
            $remainingBalance = $cart->total_sales;

            foreach ($walletTransactions as $walletTransaction) {
                if ($remainingBalance == 0) {
                    break;
                }

                $paymentAmountDetail = new PaymentAmountDetail();
                $paymentAmountDetail->wallet_transaction_id = $walletTransaction->id;
                $paymentAmountDetail->source_id = $cart->id;
                $paymentAmountDetail->source_type = get_class($cart);
                $paymentAmountDetail->input_amount = $usedInputAmount;
                $paymentAmountDetail->wallet_amount = $remainingBalance;
                
                if ($walletTransaction->remaining_amount < $remainingBalance) {
                    $paymentAmountDetail->wallet_amount = $walletTransaction->remaining_amount;

                    $walletTransaction->is_used = true;
                }

                $paymentAmountDetail->save();

                $walletTransaction->remaining_amount = $walletTransaction->remaining_amount - $paymentAmountDetail->wallet_amount;
                $walletTransaction->save();
                
                $remainingBalance -= $paymentAmountDetail->wallet_amount;
                $usedInputAmount = 0;
                
                $this->transaction($cart, $cart->customer, WalletTransactionType::LESS(), $paymentAmountDetail->wallet_amount);
            }
        }
         else {
            $paymentAmountDetail = new PaymentAmountDetail();
            $paymentAmountDetail->source_id = $cart->id;
            $paymentAmountDetail->source_type = get_class($cart);
            $paymentAmountDetail->input_amount = $inputAmount;
            $paymentAmountDetail->save();
        }

        return $cart;
    }

    private function getPricingItem(Booking $booking, BookingItem $bookingItem)
    {
        $pricing = $booking->customer->pricing;

        if($booking->customer->pricing) {
            $pricingItem = $pricing->pricingItems()
                ->where('item_id', $bookingItem->item_id)->first();
            if(!$pricingItem) {
                $pricingItem = new PricingItem([
                    'discount' => $pricing->discount_rate ?? 0,
                    'is_percentage' => true,
                ]);
            }
        } else {
            $pricingItem = new PricingItem();
        }

        return $pricingItem;
    }

    private function convertBookingItemToCartItem(Booking $booking, Cart $cart)
    {
        foreach($booking->bookingItems as $bookingItem)
        {
            $pricingItem = $this->getPricingItem($booking, $bookingItem);
            $hasPricingItem =  PricingItem::where('item_id', $bookingItem->item_id)
            ->where(
                'pricing_id',
                Customer::select('pricing_id')
                    ->where('id', $booking->customer_id)
                    ->pluck('pricing_id')->first()
            )
            ->exists();

            $cartItem = $bookingItem->cartItem;
            !$cartItem && $cartItem = new CartItem();
            $cartItem->cart_id = $cart->id;
            $cartItem->item_id = $bookingItem->item_id;
            $cartItem->booking_item_id = $bookingItem->id;
            $cartItem->quantity = $bookingItem->served_quantity;
            $cartItem->price = $bookingItem->price;
            $cartItem->discount = $bookingItem->total_discount;
            $cartItem->item_discount = $hasPricingItem ? object_get($pricingItem, 'discount', 0) : $bookingItem->discount;
            $cartItem->is_item_discount_percentage = $hasPricingItem ? object_get($pricingItem, 'is_percentage', 0) : $bookingItem->is_discount_percentage;
            $cartItem->receipt_date = $cart->receipt_date;
            $cartItem->total_amount = $cartItem->quantity * $cartItem->unit_price_with_discount;
            $cartItem->save();

            foreach($bookingItem->served_quantity_sizes as $size) {
                $cartItem->sizes()->attach($size, ['total' => $size->pivot_total]);
            }
        }
    }

    public function assignCartItemsInventories($cart)
    {
        if(get_class($cart) === Cart::class) {
            DB::transaction(function () use ($cart) {
                $totalCartGrossProfit = 0;
                $totalCartCostOfSales = 0;
                foreach ($cart->cartItems as $cartItem) {
                    $cartItemCostDetails = $this->assignCartItemInventories($cartItem);

                    $totalCartItemCostOfSales = $cartItemCostDetails['cartItemCostOfSales'];
                    $totalCartItemGrossProfit = $cartItem->bookingItem->served_quantity_total_price
                        - $cartItemCostDetails['cartItemCostOfSales'];
                    $totalCartItemCost = $cartItemCostDetails['cartItemCost'];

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
}
