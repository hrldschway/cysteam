<?php

namespace App\Http\Livewire\PurchaseOrders;

use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\ReceiptEntry as ReceiptEntryModel;
use Livewire\Component;

class ReceiptEntry extends Component
{
    public PurchaseOrder $purchaseOrder;

    public $receiptEntries;

    public function updatedReceiptEntries()
    {

    }

    public function mount($purchaseOrderId)
    {
        $this->purchaseOrder = PurchaseOrder::find($purchaseOrderId);
        
        foreach($this->purchaseOrder->purchaseOrderItems as $purchaseOrderItem) {
            if($purchaseOrderItem->receiptEntry) {
                $this->receiptEntries[$purchaseOrderItem->id] = ReceiptEntryModel::where('purchase_order_item_id', $purchaseOrderItem->id)->first();
            } else {
                $this->receiptEntries[$purchaseOrderItem->id] = new ReceiptEntryModel();
            }
        }
    }

    public function render()
    {
        return view('livewire.purchase-orders.receipt-entry');
    }
}
