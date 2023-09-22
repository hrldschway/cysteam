<?php

namespace App\Http\Livewire\Bank;

use App\Models\BankTransaction;
use App\Models\Disbursement;
use App\Models\Payment;
use App\Models\SystemBankTransaction;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\WithPagination;
use LivewireUI\Modal\ModalComponent;

class TransactionForm extends ModalComponent
{
    use LivewireAlert, WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $bankTransaction;
    public $systemTransaction;
    public $url;

    protected function rules()
    {
        return [
            'systemTransaction' => ['bail', 'required']
        ];
    }

    public function messages()
    {
        return [
            'systemTransaction.required' => 'Transaction field is required.'
        ];
    }

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteSystemBankTransaction'
        ];
    }

    public static function modalMaxWidth(): string
    {
        return '4xl';
    }

    public function mount($bankTransactionId)
    {
        $this->bankTransaction = BankTransaction::find($bankTransactionId);
        if ($this->bankTransaction->type == 'debit') {
            $this->url = 'bank-transactions/disbursements';
        } else {
            $this->url = 'bank-transactions/payments';
        }
    }

    public function updatedSystemTransaction($value)
    {
        if ($value != '') {
            if ($this->bankTransaction->type == 'debit') {
                $disbursement = Disbursement::find($value);
                $payableTransaction = $disbursement->payableTransaction;
                $sourceId = $payableTransaction->source_id;
                $sourceType = $payableTransaction->source_type;
                $totalAmount = $payableTransaction->amount;
            } else {
                $payment = Payment::find($value);
                $collectionTransaction = $payment->collectionTransaction;
                $sourceId = $collectionTransaction->source_id;
                $sourceType = $collectionTransaction->source_type;
                $totalAmount = $collectionTransaction->amount;
            }
    
            $systemBankTransaction = new SystemBankTransaction();
            $systemBankTransaction->bank_transaction_id = $this->bankTransaction->id;
            $systemBankTransaction->source_id = $sourceId;
            $systemBankTransaction->source_type = $sourceType;
            $systemBankTransaction->total = $totalAmount;
            $systemBankTransaction->user_id = auth()->user()->id;
            $systemBankTransaction->save();
    
            $this->bankTransaction->source_amount += $systemBankTransaction->total;
            $this->bankTransaction->save();
    
            $value = null;
            
            $this->emitTo('bank.transaction-form', 'refresh');
            $this->emitTo('bank.transactions', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The system bank transaction was successfully linked to bank transaction.',
            ]);
    
            $this->dispatchBrowserEvent('reset-system-bank-transaction-select');
        }
    }

    public function delete(SystemBankTransaction $systemBankTransaction)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'title' => 'Remove Transaction',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteSystemBankTransaction',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Remove',
            'reverseButtons' => true,
            'data' => ['systemBankTransaction' => $systemBankTransaction->id]
        ]);
    }

    public function deleteSystemBankTransaction($data)
    {
        if ($systemBankTransaction = SystemBankTransaction::find(Arr::get($data, 'data.systemBankTransaction'))) {
            $systemBankTransaction->delete();
            
            $this->bankTransaction->source_amount -= $systemBankTransaction->total;
            $this->bankTransaction->save();
            
            $this->emitTo('bank.transactions', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The system bank transaction has been removed.',
            ]);
        }
    }

    public function done()
    {
        $this->closeModal();
    }

    public function render()
    {
        $systemBankTransactions = $this->bankTransaction->systemBankTransactions()
            ->orderByDesc('id')->paginate(5);

        return view('livewire.bank.transaction-form', 
            compact(
                'systemBankTransactions'
            ));
    }
}
