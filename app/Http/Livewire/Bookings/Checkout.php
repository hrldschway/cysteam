<?php

namespace App\Http\Livewire\Bookings;

use App\Enums\CartPaymentType;
use App\Models\Booking;
use App\Models\Collection;
use App\Traits\Cartable;
use App\Traits\Receiptable;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Checkout extends Component
{
    use Cartable, Receiptable, LivewireAlert;

    public $bookingId;

    public $totalPriceWithSalesDiscount;

    public $bank = null;

    public $cheque = null;

    // Booking-level discount inputs
    public $salesDiscount = 0;
    public $isSalesDiscountPercentage = false;

    public $cash = 0;

    public $change = null;

    public $transactionType = CartPaymentType::CREDIT;

    public $sessionMessage = null;

    public $isCreditLimitReached = false;

    public $remainingAmount;

    public $walletAmount = 0;
    public $selectedWalletTransactions = [];
    public $isUseWallet = false;

    protected $listeners = ['getWalletAmount', 'toggleWalletOff', 'checkout'];

    public function updatedSalesDiscount($value)
    {
        // Normalize
        $this->salesDiscount = floatval($value ?: 0);
    }

    public function applySalesDiscount()
    {
        $booking = Booking::find($this->bookingId);

        // Validate discount
        if ($this->isSalesDiscountPercentage && ($this->salesDiscount < 0 || $this->salesDiscount > 100)) {
            $this->addError('salesDiscount', 'Percentage discount must be between 0 and 100.');
            return;
        }

        if (!$this->isSalesDiscountPercentage && $this->salesDiscount < 0) {
            $this->addError('salesDiscount', 'Discount amount must be positive.');
            return;
        }

        // Persist to booking
        // Only write to the tinyInteger `sales_discount` column when it's a percentage.
        // For fixed amounts we store the explicit value in `sales_discount_amount` and set `sales_discount` to 0.
        if ($this->isSalesDiscountPercentage) {
            // store rounded integer percent (column is tinyInteger)
            $booking->sales_discount = intval(round($this->salesDiscount));
        } else {
            $booking->sales_discount = 0;
        }

        $booking->is_sales_discount_percentage = $this->isSalesDiscountPercentage;

        // If fixed amount, store explicit sales_discount_amount; otherwise clear it so computed accessor is used
        if (!$this->isSalesDiscountPercentage) {
            $booking->sales_discount_amount = $this->salesDiscount;
        } else {
            $booking->sales_discount_amount = null;
        }

        $booking->save();

        // Update computed totals in the component
        $this->totalPriceWithSalesDiscount = $booking->sales_discount_price;
        $this->remainingAmount = $this->totalPriceWithSalesDiscount - $this->walletAmount;

        // Notify UI of change
        $this->emitSelf('refresh');
        $this->dispatchBrowserEvent('sales-discount-applied', ['amount' => $booking->sales_discount_amount]);
    }

    public function getDiscountPreviewProperty()
    {
        $booking = Booking::find($this->bookingId);
        if (!$booking) return ['amount' => 0, 'label' => ''];

        // if fixed amount chosen
        if (!$this->isSalesDiscountPercentage && $this->salesDiscount > 0) {
            return ['amount' => round($this->salesDiscount, 2), 'label' => 'Fixed'];
        }

        // percentage preview
        $base = $booking->served_quantity_total_payment ?: $booking->gross_amount_with_item_discount;
        $amount = round($base * ($this->salesDiscount / 100), 2);

        return ['amount' => $amount, 'label' => $this->salesDiscount . '%'];
    }

    public function selectQuickPercent($p)
    {
        $this->salesDiscount = floatval($p);
    }

    public function clearSalesDiscount()
    {
        $booking = Booking::find($this->bookingId);
        if (!$booking) return;

        // Clear stored discount fields on booking
        $booking->sales_discount = 0;
        $booking->is_sales_discount_percentage = false;
        $booking->sales_discount_amount = null;
        $booking->save();

        // Reset component state
        $this->salesDiscount = 0;
        $this->isSalesDiscountPercentage = false;
        $this->totalPriceWithSalesDiscount = $booking->sales_discount_price;
        $this->remainingAmount = $this->totalPriceWithSalesDiscount - $this->walletAmount;

        $this->emitSelf('refresh');
        $this->dispatchBrowserEvent('sales-discount-cleared');
    }

    protected function rules()
    {
        if ($this->transactionType == CartPaymentType::CHEQUE) {
            return [
                'cash' => ['nullable', 'numeric', 'min:0', 'gte:' . $this->totalPriceWithSalesDiscount],
                'bank' => ['required'],
                'cheque' => ['required', 'numeric'],
            ];
        } elseif ($this->transactionType == CartPaymentType::CASH) {
            return [
                'cash' => ['nullable', 'numeric', 'min:0', 'gte:' . $this->remainingAmount],
            ];
        } else {
            return [
                'cash' => ['nullable'],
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

    public function getWalletAmount($amount, $walletTransactionIds = [])
    {
        $this->walletAmount = $amount;
        $this->selectedWalletTransactions = $walletTransactionIds;

        $booking = Booking::find($this->bookingId);

        if ($booking->sales_discount_price > $this->walletAmount) {
            $this->remainingAmount = $booking->sales_discount_price - $this->walletAmount;
        } elseif ($booking->sales_discount_price < $this->walletAmount) {
            $this->remainingAmount = 0;
        }

        if ($this->walletAmount == 0) {
            $this->isUseWallet = false;
        }
    }

    public function toggleWalletOff()
    {
        if ($this->walletAmount == 0) {
            $this->isUseWallet = false;
        }
    }

    public function updatedCash($value)
    {
        if (!$value) $value = 0;

        $this->change = $value - $this->remainingAmount;

        if ($this->transactionType == CartPaymentType::CHEQUE) {
            $this->change = $value - $this->totalPriceWithSalesDiscount;
        }
    }

    public function updatedTransactionType($value)
    {
        $this->isCreditLimitReached = false;

        if ($value == CartPaymentType::CREDIT) {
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
        $this->validate();
        $booking = Booking::find($this->bookingId);
        if ($this->transactionType == CartPaymentType::CASH()) {
            if (($this->walletAmount == 0 && !$this->cash)) {
                $this->addError('cash', "The cash field is required.");
                return;
            }
            if ($this->walletAmount < $booking->sales_discount_price && !$this->cash) {
                $this->addError('cash', "The cash field is required for the remaining amount.");
                return;
            }
        }

        if ($this->isCreditLimitReached === false) {
            try {
                DB::beginTransaction();
                $inputAmount = (float) $this->cash;
                $cash = $inputAmount + $this->walletAmount;
                if ($this->walletAmount > $booking->sales_discount_price) {
                    $cash = $booking->sales_discount_price + $inputAmount;
                }
                $cart = $this->convertBookingToCart(
                    $booking,
                    $this->transactionType,
                    $cash,
                    $this->bank,
                    $this->cheque,
                    $inputAmount,
                    $this->selectedWalletTransactions
                );
                $this->assignCartGeneralInventories($cart);
                if ($cart->receipts()->doesntExist()) {
                    $this->generateReceipt($cart, true);
                }
                DB::commit();
                session()->flash('message', 'The booking was successfully booked.');
                if ($cart->payment_type == CartPaymentType::CREDIT) {
                    redirect()->route('collections.transactions', $cart->customer->id);
                    return;
                } else {
                    redirect()->route('reports.receiptDetail', $cart->id);
                    return;
                }
            } catch (\Throwable $th) {
                DB::rollBack();
                throw ($th);
            }
        } else {
            $this->alert('warning', 'Credit Limit Reached', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The customer has exhausted all of their credit limit.',
            ]);
        }
    }

    public function confirmCheckout()
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => 3000,
            'timer' => null,
            'toast' => false,
            'title' => 'Checkout Booking',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'checkout',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Confirm',
            'reverseButtons' => true,
        ]);
    }

    public function mount($booking)
    {
        $this->bookingId = $booking;
        $booking = Booking::find($this->bookingId);
        if ($booking) {
            $this->totalPriceWithSalesDiscount = $booking->sales_discount_price;
            $this->remainingAmount = $this->totalPriceWithSalesDiscount;
            // Initialize the editable discount fields with booking values
            // Default to fixed amount mode unless the booking explicitly has a percentage flag
            $this->isSalesDiscountPercentage = $booking->is_sales_discount_percentage ?? false;

            if ($this->isSalesDiscountPercentage) {
                $this->salesDiscount = $booking->sales_discount ?? 0;
            } else {
                // If there's an explicit stored fixed amount use it; otherwise default to 0
                $this->salesDiscount = $booking->sales_discount_amount ?? 0;
            }
        }
    }

    public function getBooking()
    {
        return Booking::find($this->bookingId);
    }

    public function refresh()
    {
        $this->getBooking();
    }

    public function render()
    {
        $booking = $this->getBooking();

        $cartPaymentTypes = [CartPaymentType::CHEQUE(), CartPaymentType::CASH(), CartPaymentType::CREDIT()];

        return view('livewire.bookings.checkout', compact('booking', 'cartPaymentTypes'));
    }
}
