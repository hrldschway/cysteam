<?php

namespace App\Http\Livewire\Bookings;

use App\Enums\CartPaymentType;
use App\Models\Booking;
use App\Models\Cart;
use App\Traits\GeneralInventorable;
use App\Traits\Cartable;
use App\Traits\Receiptable;
use Livewire\Component;

class Checkout extends Component
{
    use Cartable, GeneralInventorable, Receiptable;

    public $bookingId;

    public $grossAmount;

    public $itemDiscountAmount;

    public $vatableSales;
    
    public $vatAmount;

    public $totalSales;

    public $salesDiscountAmount;

    public $totalPriceWithSalesDiscount;

    public $bank = null;

    public $cheque = null;
    
    public $cash = null;

    public $change = null;

    public $transactionType = CartPaymentType::CASH;

    public $sessionMessage = null;

    public $selectedWallet = false;

    public $useWalletAmount = 0;

    public $isCreditLimitReached = false;

    public function updatedSelectedWallet($value)
    {
        $booking = Booking::find($this->bookingId);

        if (empty($this->cash) || $this->cash === null) {
            $this->cash = 0;
        }

        if ($value) {
            $walletBalance = $booking->customer->wallet->balance;

            $toPay = $this->totalPriceWithSalesDiscount - $this->cash;

            if ($toPay > $walletBalance) {
                $this->useWalletAmount = $walletBalance;
                $this->cash = $this->cash + $this->useWalletAmount;
            }else if ($toPay <= $walletBalance){
                $this->useWalletAmount = $toPay;
                $this->cash = round($this->useWalletAmount + $this->cash, 2);
            }
        }else{
            if ($this->cash > $this->useWalletAmount) {
                $this->cash = round($this->cash - $this->useWalletAmount, 2);
            }else{
                $this->cash = round($this->useWalletAmount - $this->cash, 2);
            }

            $this->useWalletAmount = 0;
            $this->validateOnly('cash');
        }
    }

    protected function rules()
    {
        if($this->transactionType == CartPaymentType::CHEQUE) {
            return [
                'cash' => ['required', 'numeric', 'min:0', 'gte:' . $this->totalPriceWithSalesDiscount],
                'bank' => ['required'],
                'cheque' => ['required', 'numeric'],
            ];
        } else {
            return [
                'cash' => ['required', 'numeric', 'min:0', 'gte:' . $this->totalPriceWithSalesDiscount],
            ];
        }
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

    public function updatedTransactionType($value)
    {
        $this->isCreditLimitReached = false;

        if($value == CartPaymentType::CREDIT)
        {
            $booking = Booking::find($this->bookingId);
    
            $customerCreditLimit = $booking->customer->credit_limit;

            $creditLimit = (float) Cart::where('customer_id', $booking->customer->id)
                ->where(function($query) {
                    $query->where('payment_type', CartPaymentType::CREDIT);
                })->sum('total_sales') + (float) $this->totalPriceWithSalesDiscount;

            $this->isCreditLimitReached = $creditLimit >= $customerCreditLimit;
        }
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function checkout()
    {
        ($this->transactionType == CartPaymentType::CASH() 
            || $this->transactionType == CartPaymentType::CHEQUE())
            && $this->validate();

        if($this->isCreditLimitReached === false) {
            $booking = Booking::find($this->bookingId);

            $cart = $this->convertBookingToCart($booking, $this->transactionType, $this->cash, $this->bank, $this->cheque, $this->selectedWallet, $this->useWalletAmount);
    
            $this->assignCartItemsInventories($cart);

            $this->generateReceipt($cart, true);
    
            session()->flash('message', 'The booking was successfully booked.');
    
            if ($cart->payment_type == CartPaymentType::CREDIT()) {
                return redirect()->route('collections.transactions', $cart->customer->id);
            } else {
                return redirect()->route('reports.receiptDetail', $cart->id);
            }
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

        $cartPaymentTypes = CartPaymentType::getValues();

        return view('livewire.bookings.checkout', compact('booking', 'cartPaymentTypes'));
    }
}
