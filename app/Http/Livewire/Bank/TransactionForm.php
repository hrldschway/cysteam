<?php

namespace App\Http\Livewire\Bank;

use App\Models\BankTransaction;
use App\Models\Cart;
use App\Models\CollectionTransaction;
use App\Models\PayableTransaction;
use App\Models\PurchaseOrder;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class TransactionForm extends ModalComponent
{
    use LivewireAlert;

    public $bankTransaction;
    public $transactionName;
    public $systemTransaction;
    public $cart;
    public $purchaseOrder;
    public $linkDisplay = '';
    public $sourceType;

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

    public function mount($bankTransactionId)
    {
        $this->bankTransaction = BankTransaction::find($bankTransactionId); 
        
        if ($this->bankTransaction->source_id) {
            switch ($this->bankTransaction->source_type) {
                case CollectionTransaction::class:
                    $collectionTransaction = CollectionTransaction::find($this->bankTransaction->source_id);
                    switch ($collectionTransaction->source_type) {
                        case Cart::class:
                            $this->transactionName = '₱' . number_format($collectionTransaction->amount) . ' - ' . 'Cart';
                            break;
                        default:
                            $this->transactionName = '₱' . number_format($this->bankTransaction->source_amount) . ' - ' . 'Unknown';
                            break;
                    }
                    break;
                case PayableTransaction::class:
                    $payableTransaction = PayableTransaction::find($this->bankTransaction->source_id);
                    switch ($payableTransaction->source_type) {
                        case PurchaseOrder::class:
                            $this->transactionName = '₱' . number_format($payableTransaction->amount) . ' - ' . 'Purchase Order';
                            break;
                        default:
                            $this->transactionName = '₱' . number_format($this->bankTransaction->source_amount) . ' - ' . 'Unknown';
                            break;
                    }
            }
        }
    }

    public function updatedSystemTransaction($value)
    {
        $words = explode(" ", $value);

        $sourceId = $words[0];
        $type = $words[1];

        if ($type == 'Account') {
            $collectionTransaction = CollectionTransaction::find($sourceId);
            switch ($collectionTransaction->source_type) {
                case Cart::class:
                        $this->linkDisplay = '';
                        $this->cart = Cart::find($collectionTransaction->source_id);
                        $this->sourceType = get_class($this->cart);
                    break;
                
                default:
                        $this->linkDisplay = 'N/A' . ' - ' . '₱' . number_format($collectionTransaction->amount);
                    break;
            }
        } elseif ($type == 'Payable') {
            $payableTransaction = PayableTransaction::find($sourceId);
                switch ($payableTransaction->source_type) {
                    case PurchaseOrder::class:
                            $this->linkDisplay = '';
                            $this->purchaseOrder = PurchaseOrder::find($payableTransaction->source_id);
                            $this->sourceType = get_class($this->purchaseOrder);
                        break;
                    default:
                            $this->linkDisplay = 'N/A' . ' - ' . '₱' . number_format($payableTransaction->amount);
                        break;
                }
        }
    }

    public function save()
    {
        $this->validate();

        $words = explode(" ", $this->systemTransaction);

        $sourceId = $words[0];
        $type = $words[1];
        $sourceAmount = 0;
        $sourceType = null;

        if ($type == 'Account') {
            $collectionTransaction = CollectionTransaction::find($sourceId);
            $sourceType = get_class($collectionTransaction);
            $sourceAmount = $collectionTransaction->amount;
        } elseif ($type == 'Payable') {
            $payableTransaction = PayableTransaction::find($sourceId);
            $sourceType = get_class($payableTransaction);
            $sourceAmount = $payableTransaction->amount;
        }

        if (!$sourceType) {
            $this->alert('error', 'Invalid Source Type', [
                'position' => 'center',
                'timer' => null,
                'toast' => false,
                'text' => 'Invalid source type selected.',
                'confirmButtonText' => 'OK',
                'showConfirmButton' => true,
                'showCancelButton' => false,
                'showCloseButton' => false,
            ]);
            return;
        }
        
        $this->bankTransaction->source_id = $sourceId;
        $this->bankTransaction->source_type = $sourceType;
        $this->bankTransaction->source_amount = $sourceAmount;
        $this->bankTransaction->linked_by = auth()->user()->id;
        $this->bankTransaction->save();

        $this->closeModal();
        $this->emitTo('bank.transactions', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Bank transaction was successfully linked to system transaction.',
        ]);
    }

    public function render()
    {
        return view('livewire.bank.transaction-form');
    }
}
