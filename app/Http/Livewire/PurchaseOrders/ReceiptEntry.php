<?php

namespace App\Http\Livewire\PurchaseOrders;

use App\Models\Item;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\ReceiptEntry as ReceiptEntryModel;
use Illuminate\Support\Collection;
use Livewire\Component;
use Livewire\WithPagination;

class ReceiptEntry extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected function getListeners() {
        return ['saveToInventory'];
    }

    public PurchaseOrder $purchaseOrder;
    
    public $receiptEntries;

    public function saveToInventory($receiptEntryId)
    {
        
        request()->session()->flash('status', 'The receipt entry was added to inventory.');

        redirect()->route('receiptEntries.receiptEntry', $this->purchaseOrder->id);
    }

    public function confirm($receiptEntryId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['receiptEntryId' => $receiptEntryId]);
    }

    public function mount($purchaseOrderId)
    {
        $this->purchaseOrder = PurchaseOrder::find($purchaseOrderId);
    }

    public function render()
    {
        $purchaseOrderItems = $this->purchaseOrder->purchaseOrderItems()->paginate();
        
        foreach($purchaseOrderItems as $purchaseOrderItem) {
            if($purchaseOrderItem->receiptEntry) {
                $receiptEntries[$purchaseOrderItem->id] = ReceiptEntryModel::where('purchase_order_item_id', $purchaseOrderItem->id)->first();
            } else {
                $receiptEntries[$purchaseOrderItem->id] = new ReceiptEntryModel();
                $receiptEntries[$purchaseOrderItem->id]->item_id = $purchaseOrderItem->item->id;
                $receiptEntries[$purchaseOrderItem->id]->purchase_order_item_id = $purchaseOrderItem->id;
                $receiptEntries[$purchaseOrderItem->id]->received_quantity = 0;
                $receiptEntries[$purchaseOrderItem->id]->balance = ($purchaseOrderItem->quantity - $receiptEntries[$purchaseOrderItem->id]->received_quantity);
                $receiptEntries[$purchaseOrderItem->id]->cost_per_unit = ($receiptEntries[$purchaseOrderItem->id]->received_quantity * $purchaseOrderItem->discounted_price);
                $receiptEntries[$purchaseOrderItem->id]->total_cost = ($receiptEntries[$purchaseOrderItem->id]->received_quantity * $receiptEntries[$purchaseOrderItem->id]->price);
                $receiptEntries[$purchaseOrderItem->id]->save();
            }
        }

        return view('livewire.purchase-orders.receipt-entry', compact('purchaseOrderItems', 'receiptEntries'));
    }
}
