<?php

namespace App\Http\Livewire\Reports;

use App\Enums\CollectionTransactionType;
use App\Enums\ModeOfPayment;
use App\Models\Cart;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Traits\CollectionTrait;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class CashCreditSwitch extends Component
{
    use LivewireAlert, CollectionTrait;

    public $cart;
    public $alertTitle;

    public function getListeners()
    {
        return [
            'hasPaymentAlert'
        ];
    }

    public function mount($cartId)
    {
        $this->cart = Cart::find($cartId);

        if ($this->cart->payment_type == ModeOfPayment::CASH) {
            $this->alertTitle = 'Convert Cash to Credit?';
        } else if ($this->cart->payment_type == ModeOfPayment::CREDIT) {
            $this->alertTitle = 'Convert Credit to Cash?';
        }
    }

    public function switchPaymentType()
    {
        if ($this->cart->payment_type == ModeOfPayment::CASH) {
            $this->convertCashToCredit();
        } else if ($this->cart->payment_type == ModeOfPayment::CREDIT) {
            $this->convertCreditToCash();
        }
    }

    public function convertCashToCredit()
    {
        $this->cart->payment_type = ModeOfPayment::CREDIT;
        $this->cart->cash = 0;
        $this->cart->change = 0;
        $this->cart->save();

        $receipt = $this->cart->receipts->where('reference_number', $this->cart->reference_number)->first();
        $receipt->payment_type = ModeOfPayment::CASH;
        $receipt->cash = 0;
        $receipt->change = 0;
        $receipt->save();
        

        $this->collectionTransaction($this->cart, $this->cart->customer, CollectionTransactionType::ADD(), $this->cart->total_sales);
        $this->setCartDueDate($this->cart);

        $successMessage = 'The payment type was successfully converted from cash to credit.';
        
        $this->dispatchBrowserEvent('success-message', compact('successMessage'));
        return redirect()->route('reports.receiptDetail', $this->cart->id);
    }

    public function convertCreditToCash()
    {
        if ($cartCollectionTransaction = CollectionTransaction::where('source_id', $this->cart->id)
            ->where('source_type', Cart::class)->first()
        ) {
            $hasPayment = CollectionTransaction::selectRaw(
                'IF(COUNT(collection_transactions.id), true, false) as has_payment'
            )
                ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                    $leftJoin->on('cancelled.source_id', 'collection_transactions.source_id')
                        ->where('cancelled.type', CollectionTransactionType::CANCEL);
                })
                ->where('collection_transactions.type', CollectionTransactionType::PAYMENT)
                ->where('collection_transactions.reference_id', $cartCollectionTransaction->id)
                ->whereNull('cancelled.id')
                ->pluck('has_payment')->first();

            if (!$hasPayment) {
                if ($collection = Collection::find($cartCollectionTransaction->collection_id)) {
                    $lastPayment = CollectionTransaction::select(
                        'collection_transactions.amount',
                        'payments.date'
                    )
                        ->leftJoin('collection_transactions as cancelled', function ($leftJoin) {
                            $leftJoin->on('cancelled.id', 'collection_transactions.source_id')
                                ->where('cancelled.type', CollectionTransactionType::CANCEL);
                        })
                        ->join('payments', 'payments.id', 'collection_transactions.source_id')
                        ->where('collection_transactions.type', CollectionTransactionType::PAYMENT)
                        ->where('collection_transactions.collection_id', $collection->id)
                        ->orderByDesc('payments.date')
                        ->first();
        
                    $collection->balance -= $this->cart->total_sales;
                    $collection->last_payment = object_get($lastPayment, 'amount') ?? 0;
                    $collection->last_payment_at = object_get($lastPayment, 'date');
                    $collection->save();
                }

                $this->cart->payment_type = ModeOfPayment::CASH;
                $this->cart->cash = $this->cart->total_sales;
                $this->cart->save();

                $receipt = $this->cart->receipts->where('reference_number', $this->cart->reference_number)->first();
                $receipt->payment_type = ModeOfPayment::CASH;
                $receipt->cash = $this->cart->cash;
                $receipt->save();

                $cartCollectionTransaction->delete();

                $successMessage = 'The payment type was successfully converted from credit to cash.';
                
                $this->dispatchBrowserEvent('success-message', compact('successMessage'));
                return redirect()->route('reports.receiptDetail', $this->cart->id);
            } else {
                $this->dispatchBrowserEvent('has-payment-alert');
            }
        }
    }

    public function validateSwitchPaymentTypePassword(int $cartId, $attributes = [])
    {
        $validator = Validator::make($attributes, [
            'password' => ['required', function ($attr, $value, $fail) {
                if (!Hash::check($value, object_get(auth()->user(), 'password'))) {
                    $fail('Incorrect password. Please try again.');
                }
            }],
        ], [
            'password.required' => 'Enter your password.',
        ]);
        return $validator->errors()->first();
    }

    public function openSwitchPaymentTypeAlert(int $cartId)
    {
        $cart = Cart::select('id')->where('id', $cartId)->first();
        $this->dispatchBrowserEvent('switch-payment-type-password-input', compact('cart'));
    }

    public function render()
    {
        return view('livewire.reports.cash-credit-switch');
    }
}
