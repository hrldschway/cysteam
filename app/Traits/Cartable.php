<?php

namespace App\Traits;

use App\Enums\CartPaymentType;
use App\Enums\CartState;
use App\Enums\CheckoutStateType;
use App\Enums\GeneralInventoryType;
use App\Enums\WalletTransactionType;
use App\Models\Booking;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\GeneralInventory;
use App\Models\PaymentAmountDetail;
use App\Models\ReceiptNumberLog;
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
        if (!$cartId) {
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
        // If booking has an explicit sales discount amount stored, use it as cart discount; otherwise use booking's computed amount
        $cart->discount = $booking->sales_discount_amount ?? 0;
        $cart->gross_amount = $booking->gross_amount;
        $cart->vat_type = $booking->vat_type ?? 'vat_sale'; // Transfer VAT type from booking
        
        // Set VAT-aware sales amounts
        if ($booking->isVatSale()) {
            $cart->vatable_sales = $booking->vatable_sales;
            $cart->vat_amount = $booking->vat_amount;
        } else {
            // For zero rated and VAT exempt, no VAT amount
            $cart->vatable_sales = $booking->gross_amount - ($booking->item_discount_amount + $booking->sales_discount_amount);
            $cart->vat_amount = 0;
        }
        
        // total_sales should reflect the net payable after item and sales discounts
        $cart->total_sales = round($booking->sales_discount_price, 2);
        $cart->state = CartState::COMPLETED();
        $cart->reference_number = $this->generateReferenceNumber($booking);
        $cart->is_paid = ($transactionType == CartPaymentType::CASH) ? true : false;
        $cart->bank = ($transactionType == CartPaymentType::CHEQUE) ? $bank : null;
        $cart->cheque = ($transactionType == CartPaymentType::CHEQUE) ? $cheque : null;
        $cart->sales_discount = object_get($booking->customer->pricing, 'sales_discount', 0);
        $cart->is_sales_discount_percentage = object_get($booking->customer->pricing, 'is_percentage', 0);
        $cart->salesman_id = auth()->user()->id;
        $cart->remarks = $booking->remarks;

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
        } else {
            $cart->receipt_date = Carbon::parse(now())->timezone(auth()->user()->timezone)->format('Y-m-d H:i:s');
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

        // Determine type and receipt number based on which is not null
        $receiptType = null;
        $receiptNumber = null;
        if (!is_null($cart->si_number)) {
            $receiptType = 'Sales Invoice';
            $receiptNumber = $cart->si_number;
        } elseif (!is_null($cart->dr_number)) {
            $receiptType = 'Delivery Receipt';
            $receiptNumber = $cart->dr_number;
        }
        if ($receiptType && $receiptNumber) {
            $receiptNumberLog = new ReceiptNumberLog();
            $receiptNumberLog->cart_id = $cart->id;
            $receiptNumberLog->type = $receiptType;
            $receiptNumberLog->log_at = $cart->receipt_date;
            $receiptNumberLog->receipt_number = $receiptNumber;
            $receiptNumberLog->save();
        }

        $this->convertBookingItemToCartItem($booking, $cart);
        $booking->is_done = true;
        $booking->checkout_status = CheckoutStateType::COMPLETED;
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
        } else {
            $paymentAmountDetail = new PaymentAmountDetail();
            $paymentAmountDetail->source_id = $cart->id;
            $paymentAmountDetail->source_type = get_class($cart);
            $paymentAmountDetail->input_amount = $inputAmount;
            $paymentAmountDetail->save();
        }

        return $cart;
    }

    private function convertBookingItemToCartItem(Booking $booking, Cart $cart)
    {
        foreach ($booking->bookingItems as $bookingItem) {
            $cartItem = CartItem::firstOrNew([
                'booking_item_id' => $bookingItem->id
            ]);
            $cartItem->cart_id = $cart->id;
            $cartItem->item_id = $bookingItem->item_id;
            $cartItem->booking_item_id = $bookingItem->id;
            $cartItem->quantity = $bookingItem->served_quantity;
            $cartItem->price = $bookingItem->price;
            $cartItem->discount = $bookingItem->total_discount;
            $cartItem->final_price = $bookingItem->final_price;
            $cartItem->item_discount = $bookingItem->discount;
            $cartItem->is_item_discount_percentage = $bookingItem->is_discount_percentage;
            $cartItem->receipt_date = $cart->receipt_date;
            $cartItem->total_amount = $bookingItem->final_price * $cartItem->quantity;
            $cartItem->save();

            foreach ($bookingItem->served_quantity_sizes as $size) {
                $cartItem->sizes()->attach($size, ['total' => $size->pivot_total]);
            }
        }
    }

    public function assignCartItemsInventories(Cart $cart)
    {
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
    }

    public function assignCartGeneralInventories(Cart $cart)
    {
        foreach ($cartItems = $cart->cartItems as $cartItem) {
            if ($hasNoExistingGeneralInventory = GeneralInventory::where('source_id', $cartItem)
                ->where('source_type', get_class($cartItem))
                ->doesntExist()
            ) {
                $generalInventory = $this->generateGeneralInventory(
                    $cartItem,
                    GeneralInventoryType::CREDIT(),
                    $cartItem->quantity,
                    $cartItem->item_id
                );
            }
        }
        $this->assignCartItemsInventories($cart);
    }
}
