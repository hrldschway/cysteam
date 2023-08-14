<?php

namespace App\Http\Livewire\PurchaseOrders;

use App\Enums\TransactionNumberType;
use App\Models\PurchaseOrder;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class EditTransactionNumber extends ModalComponent
{
    use LivewireAlert;

    public $purchaseOrderId;
    public $transactionNumberType, $transactionNumber, $transactionDate;
    public $transactionNumberTypes;

    protected function rules()
    {
        return [
            'transactionNumberType' => ['nullable'],
            'transactionNumber' => [function ($attr, $value, $fail) {
                if (in_array($this->transactionNumberType, $this->transactionNumberTypes) && !$value) {
                    $fail('Please input the transaction number.');
                }
            }],
            'transactionDate' => [function ($attr, $value, $fail) {
                if (in_array($this->transactionNumberType, $this->transactionNumberTypes) && !$value) {
                    $fail('Please input the transaction date.');
                }
            }]
        ];
    }

    protected function getPurchaseOrder(): PurchaseOrder
    {
        return PurchaseOrder::find($this->purchaseOrderId);
    }

    protected function getTransactionNumberTypes()
    {
        return TransactionNumberType::getValues();
    }

    public function save()
    {
        $this->validate();
        $purchaseOrder = $this->getPurchaseOrder();
        $purchaseOrder->transaction_number_type = $this->transactionNumberType;
        $purchaseOrder->transaction_number = $this->transactionNumber;
        $purchaseOrder->transaction_number_date = $this->transactionDate ? $this->transactionDate : null;
        $purchaseOrder->save();
        $this->closeModal();
    }

    public function mount($purchaseOrderId)
    {
        $this->purchaseOrderId = $purchaseOrderId;
        $this->transactionNumberTypes = $this->getTransactionNumberTypes();
        if ($purchaseOrder = $this->getPurchaseOrder()) {
            $this->transactionNumberType = $purchaseOrder->transaction_number_type;
            $this->transactionNumber = $purchaseOrder->transaction_number;
            $this->transactionDate = Carbon::parse($purchaseOrder->transaction_number_date)->format('Y-m-d') ?? Carbon::today()->format('Y-m-d');

        }
    }

    public function render()
    {
        return view('livewire.purchase-orders.edit-transaction-number');
    }
}
