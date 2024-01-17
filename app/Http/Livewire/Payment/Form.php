<?php

namespace App\Http\Livewire\Payment;

use App\Enums\CollectionTransactionType;
use App\Enums\LoanState;
use App\Enums\PaymentAmountType;
use App\Enums\PaymentType;
use App\Enums\WalletTransactionType;
use App\Models\Collection;
use App\Models\CollectionTransaction;
use App\Models\Loan;
use App\Models\LoanPenalty;
use App\Models\Payment;
use App\Models\PaymentAmountDetail;
use App\Models\WalletTransaction;
use App\Traits\CollectionTrait;
use App\Traits\WalletTrait;
use Carbon\Carbon;
use Livewire\Component;

class Form extends Component
{
    use WalletTrait, CollectionTrait;

    public $collectionId, $collectionTransactionId;
    public Payment $payment;
    
    public $amount = 0;
    public $walletAmount = 0;
    public $selectedWalletTransactions = [];
    public $remainingAmount;
    public $isUseWallet = false;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'getWalletAmount',
            'toggleWalletOff'
        ];
    }

    protected function rules()
    {
        return [
            'payment.amount' => ['nullable', 'numeric', 'between:0,9999999999.99', 'min:0'],
            'payment.business_style' => ['nullable'],
            'payment.date' => ['required'],
            'payment.payment_for' => ['required'],
            'payment.payment_type' => ['required'],
            'payment.bank'  => ['nullable'],
            'payment.check_number' => ['nullable']
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function getWalletAmount($amount, $walletTransactionIds = [])
    {
        $this->walletAmount = $amount;
        $this->selectedWalletTransactions = $walletTransactionIds;
        
        $collectionTransaction = CollectionTransaction::find($this->collectionTransactionId);

        if ($collectionTransaction->balance > $this->walletAmount) {
            $this->remainingAmount = $collectionTransaction->balance - $this->walletAmount;
        } elseif ($collectionTransaction->balance < $this->walletAmount) {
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

    public function savePayment($isToSoa = false)
    {
        $this->validate();

        if ($this->walletAmount == 0 && !$this->payment->amount) {
            $this->addError('payment.amount', "The amount field is required.");
            return;
        }

        $collectionTransaction = CollectionTransaction::find($this->collectionTransactionId);
           
        $this->payment($collectionTransaction);

        return $isToSoa
            ? redirect()->route('collections.transactions', $collectionTransaction->collection->customer->id)
            : redirect()->route('payments.receipt', [$collectionTransaction->collection->customer->id, $this->payment->id]);
    }

    private function payment($collectionTransaction){
        $inputAmount = $this->payment->amount ? $this->payment->amount : 0;
        $amount = $inputAmount + $this->walletAmount;
        $balance = $collectionTransaction->balance;
		$remarks = "";

        $this->payment->amount = $amount;

        if ($this->walletAmount > $balance) {
            $this->payment->amount = $balance + $inputAmount;
        }

        if ($this->payment->amount >= $balance) {
            $this->payment->amount = $balance;
            $this->payment->is_full = true;
        }

        $collection = Collection::find($this->collectionId);
        $customer = $collection->customer;

        $this->payment->collection_transaction_id = $collectionTransaction->id;
        $this->payment->customer_id = $customer->id;
        $this->payment->user_id = auth()->user()->id;
        $this->payment->date = Carbon::parse($this->payment->date)->format('Y-m-d');
        $this->payment->amount_to_words = convertNumberToWords($this->payment->amount);
        $this->payment->payment_type = $this->payment->payment_type;
        if ($collectionTransaction->source_type == LoanPenalty::class) {
            $this->payment->payment_amount_type = PaymentAmountType::PENALTY;
            $remarks = $this->payment->payment_amount_type;
        }
        $this->payment->save();

        $this->collectionTransaction($this->payment, $this->payment->customer, CollectionTransactionType::PAYMENT(), $this->payment->amount,  null, $remarks, null);

        if ($collectionTransaction->source_type == LoanPenalty::class && $collectionTransaction->loan) {
            $transactions = CollectionTransaction::where('loan_id', $collectionTransaction->loan->id)
                ->where('source_type', '!=', Payment::class)->get();
    
            if ($transactions->sum('balance') == 0) {
                $loan = Loan::find($collectionTransaction->loan->id);
                $loan->state = LoanState::FULLY_PAID;
                $loan->save();
            }
        }

        if (count($this->selectedWalletTransactions) > 0) {
            $walletTransactions = WalletTransaction::whereIn('id', $this->selectedWalletTransactions)->orderBy('amount')->get();
            $usedInputAmount = $inputAmount;
            $remainingBalance = $balance;

            foreach ($walletTransactions as $walletTransaction) {
                if ($remainingBalance == 0) {
                    break;
                }

                $paymentAmountDetail = new PaymentAmountDetail();
                $paymentAmountDetail->wallet_transaction_id = $walletTransaction->id;
                $paymentAmountDetail->source_id = $this->payment->id;
                $paymentAmountDetail->source_type = get_class($this->payment);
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

                $newWalletTransaction = new WalletTransaction();
                $newWalletTransaction->wallet_id = $walletTransaction->wallet_id;
                $newWalletTransaction->payment_id = $this->payment->id;
                $newWalletTransaction->source_id = $walletTransaction->source_id;
                $newWalletTransaction->source_type = $walletTransaction->source_type;
                $newWalletTransaction->amount = $paymentAmountDetail->wallet_amount;
                $newWalletTransaction->type = WalletTransactionType::LESS;
                $newWalletTransaction->save();
                
                $this->transaction($this->payment, $this->payment->customer, WalletTransactionType::LESS(), $paymentAmountDetail->wallet_amount);
            }
        } else {
            $paymentAmountDetail = new PaymentAmountDetail();
            $paymentAmountDetail->source_id = $this->payment->id;
            $paymentAmountDetail->source_type = get_class($this->payment);
            $paymentAmountDetail->input_amount = $inputAmount;
            $paymentAmountDetail->save();
        }
    }

    public function mount($collectionId, $collectionTransactionId)
    {
        $this->collectionId = $collectionId;
        $this->collectionTransactionId =$collectionTransactionId;

        $collectionTransaction = CollectionTransaction::find($this->collectionTransactionId);
        $this->remainingAmount = $collectionTransaction->balance;

        $this->payment = new Payment();
    }

    public function render()
    {
        $collection = Collection::find($this->collectionId);
        $customer = $collection->customer;
        $collectionTransaction = CollectionTransaction::find($this->collectionTransactionId);
        $paymentTypes = PaymentType::getValues();

        $wallet = $collection->customer->wallet;

        return view('livewire.payment.form', 
            compact(
                'collection', 
                'customer',
                'collectionTransaction', 
                'paymentTypes', 
                'wallet'
            )
        );
    }
}
