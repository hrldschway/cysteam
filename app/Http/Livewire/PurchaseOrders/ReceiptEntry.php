<?php

namespace App\Http\Livewire\PurchaseOrders;

use App\Models\PurchaseOrder;
use App\Models\ReceiptEntry as ReceiptEntryModel;
use App\Traits\GeneralInventorable;
use App\Traits\DiscountTrait;
use Livewire\Component;

class ReceiptEntry extends Component
{
    use GeneralInventorable, DiscountTrait;

    public PurchaseOrder $purchaseOrder;
    
    public $receiptEntries;

    public $messageStatus;

    protected function rules()
    {
        return [
            'purchaseOrder.invoice_number' => ['nullable']
        ];
    }

    public function updatedPurchaseOrderInvoiceNumber($value)
    {
        $this->purchaseOrder->invoice_number = $value;
        $this->purchaseOrder->save();
        $this->messageStatus = 'The invoice number was added to purchase order.';
        if(empty($value)) {
            $this->messageStatus = 'The invoice number was removed to purchase order.';
        }
        $refresh;
    }

    public function finalizeReceiptEntries()
    {
        $this->calculatePurchaseDiscounts($this->purchaseOrder);

        $this->purchaseOrder->is_finalized = true;
        $this->purchaseOrder->save();

        $refresh;
    }

    public function saveReceiptEntry($receiptEntryId, $page)
    {
        $receiptEntry = ReceiptEntryModel::find($receiptEntryId);
        $receiptEntry->is_saved = 1;
        $receiptEntry->save();
        $this->messageStatus = 'The receipt entry was saved.';
        
        return redirect()->route('receiptEntries.receiptEntry', ['purchaseOrder' => $receiptEntry->purchaseOrderItem->purchaseOrder->id, 'page' => $page]);
    }

    public function confirm($receiptEntryId, $page)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['receiptEntryId' => $receiptEntryId, 'page' => $page]);
    }

    public function mount($purchaseOrderId)
    {
        $this->purchaseOrder = PurchaseOrder::find($purchaseOrderId);
    }

    public function render()
    {
        $isReadyForInventory = !$this->purchaseOrder->purchaseOrderItems()
            ->whereHas('receiptEntry', function($query) {
                $query->where('is_saved', false); })->exists();

        $purchaseOrderItems = $this->purchaseOrder->purchaseOrderItems()->paginate();
        
        foreach($purchaseOrderItems as $purchaseOrderItem) {
            $receiptEntries[$purchaseOrderItem->id] = $purchaseOrderItem->receiptEntry;
        }

        return view('livewire.purchase-orders.receipt-entry', compact('purchaseOrderItems', 'isReadyForInventory'));
    }
}
