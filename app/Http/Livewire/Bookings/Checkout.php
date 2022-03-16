<?php

namespace App\Http\Livewire\Bookings;

use App\Enums\CartPaymentType;
use App\Models\Booking;
use App\Models\Collection;
use App\Traits\Cartable;
use App\Traits\Receiptable;
use Illuminate\Support\Facades\Validator;
use Livewire\Component;

class Checkout extends Component
{
    use Cartable, Receiptable;

    public $bookingId;

    public $totalPriceWithSalesDiscount;

    public $bank = null;

    public $cheque = null;

    public $cash = null;

    public $change = null;

    public $transactionType = CartPaymentType::CASH;

    public $sessionMessage = null;

    public $selectedWallet = false;

    public $isCreditLimitReached = false;

    public $walletAmount = null;

    public $remainingAmount;

    public $walletBalance;

    public $isButtonEnabled = true;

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
                'cash' => ['required', 'numeric', 'min:0', 'gte:' . $this->remainingAmount],
                'walletAmount' => ['nullable', 'numeric', 'min:0', 'lte:' . $this->walletBalance, 'lte:' . $this->totalPriceWithSalesDiscount],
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

    public function updatedWalletAmount($value)
    {
        $this->walletAmount = 0;
        $this->remainingAmount = $this->totalPriceWithSalesDiscount;
        $this->cash = 0;

        if ($value > 0) {
            $this->walletAmount = $value;
            $this->remainingAmount = $this->remainingAmount - $this->walletAmount;
        }
    }

    public function updatedCash($value)
    {
        $this->change = $value - $this->remainingAmount;

        if($this->transactionType == CartPaymentType::CHEQUE) {
            $this->change = $value - $this->totalPriceWithSalesDiscount;
        }
    }

    public function updatedTransactionType($value)
    {
        $this->isCreditLimitReached = false;

        if($value == CartPaymentType::CREDIT)
        {
            $booking = Booking::find($this->bookingId);

            $customerCreditLimit = $booking->customer->credit_limit;

            $creditLimit = (float) Collection::where('customer_id', $booking->customer->id)->sum('balance') + (float) $this->totalPriceWithSalesDiscount;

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

        if ($this->isButtonEnabled && $this->isCreditLimitReached === false) {
            $booking = Booking::find($this->bookingId);
            $customerWalletBalance = $booking->customer->wallet->balance;

            $cash = $this->cash;

            if ($this->walletAmount != null && $this->validate()['walletAmount'] && $customerWalletBalance >= $this->validate()['walletAmount']) {
                Validator::make($this->validate(), [
                'walletAmount' => ['nullable', 'numeric', 'min:0', 'lte:' . $this->walletBalance],
            ])->validate();

                $cash = $this->validate()['cash'] + $this->validate()['walletAmount'];
                $this->selectedWallet = true;
            }

            $cart = $this->convertBookingToCart($booking, $this->transactionType, $cash, $this->bank, $this->cheque, $this->selectedWallet, $this->walletAmount);

            $this->assignCartItemsInventories($cart);

            $this->generateReceipt($cart, true);

            $this->isButtonEnabled = false;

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
            $this->totalPriceWithSalesDiscount = $booking->sales_discount_price;
            $this->remainingAmount = $this->totalPriceWithSalesDiscount;
            $this->walletBalance = $booking->customer->wallet->balance;
        }
    }

    public function render()
    {
        $booking = Booking::find($this->bookingId);

        $cartPaymentTypes = [CartPaymentType::CHEQUE(), CartPaymentType::CASH(), CartPaymentType::CREDIT()];

        return view('livewire.bookings.checkout', compact('booking', 'cartPaymentTypes'));
    }
}
