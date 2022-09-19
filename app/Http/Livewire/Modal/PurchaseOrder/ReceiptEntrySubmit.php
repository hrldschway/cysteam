<?php

namespace App\Http\Livewire\Modal\PurchaseOrder;

use App\Models\PurchaseOrder;
use App\Traits\PayableTransactionTrait;
use Illuminate\Support\Facades\DB;
use LivewireUI\Modal\ModalComponent;

class ReceiptEntrySubmit extends ModalComponent
{
    use PayableTransactionTrait;

    public $purchaseOrderId;
    public $totalAmount;
    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'totalAmount' => ['required', 'numeric', 'min:0'],
        ];
    }

    protected function getPurchaseOrder(): PurchaseOrder
    {
        return PurchaseOrder::find($this->purchaseOrderId);
    }

    protected function getTotalAmount(): float
    {
        $purchaseOrder = $this->getPurchaseOrder();
        return object_get($purchaseOrder, 'no_payable_transaction_total_amount', 0);
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function submitPayableTransaction()
    {
        if ($purchaseOrder = $this->getPurchaseOrder()) {
            DB::transaction(function () use ($purchaseOrder) {
                $this->createPayableTransaction($purchaseOrder, $purchaseOrder->supplier->payable->id, $this->totalAmount, 'add', $purchaseOrder->due_date_at);

                $insertBatch = object_get($purchaseOrder, 'receipt_entry_inventories_latest_batch', 0) + 1;
                DB::table('receipt_entry_inventories')->whereIn('id', $purchaseOrder->receipt_entry_inventory_ids_without_payable_transaction)
                    ->update(['batch' => $insertBatch]);

                if ($purchaseOrder->receipt_entry_inventories_latest_batch > 1) {
                    $purchaseOrder->payable_amount += $this->totalAmount;
                    $purchaseOrder->save();
                }
            });

            session()->flash('status', 'The current batch of purchase order items has been added to payable.');
            return redirect()->route('receiptEntries.receiptEntry', $purchaseOrder->id);
        }
    }

    public function update()
    {
        $validated = $this->validate();

        $this->purchaseOrder->payable_amount = $validated['totalAmount'];
        $this->purchaseOrder->save();
        session()->flash('message', 'Payable amount was updated!');
    }

    public function mount(int $purchaseOrderId)
    {
        $this->purchaseOrderId = $purchaseOrderId;
        $this->totalAmount = $this->getTotalAmount();
    }

    public function render()
    {
        $purchaseOrder = $this->getPurchaseOrder();
        return view('livewire.modal.purchase-order.receipt-entry-submit', compact('purchaseOrder'));
    }
}
