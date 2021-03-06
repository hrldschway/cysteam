<?php

namespace App\Http\Livewire\PurchaseOrders;

use App\Enums\GeneralInventoryType;
use App\Enums\PurchaseOrderState;
use App\Models\Item;
use App\Models\Inventory;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\ReceiptEntry as ReceiptEntryModel;
use App\Traits\GeneralInventorable;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class ReceiptEntry extends Component
{
    use WithPagination, GeneralInventorable;

    protected $paginationTheme = 'bootstrap';

    public PurchaseOrder $purchaseOrder;
    
    public $receiptEntries;

    protected function rules()
    {
        return [
            'purchaseOrder.invoice_number' => ['nullable']
        ];
    }

    public function updatedPurchaseOrderInvoiceNumber($value)
    {
        $this->purchaseOrder->save();
        session()->flash('status', 'The invoice number was added to purchase order.');
        $refresh;
    }

    public function saveToInventory($receiptEntryId)
    {
        $purchaseOrder = $this->purchaseOrder;
        $receiptEntry = ReceiptEntryModel::find($receiptEntryId);

        DB::transaction(function () use ($purchaseOrder, $receiptEntry) {
            $withGeneralInventoryCount = $purchaseOrder->purchaseOrderItems()->whereHas('receiptEntry', function($query) { $query->whereHas('generalInventory'); })->count();
            $purchaseOrderItemsCount = $purchaseOrder->purchaseOrderItems->count();
    
            if(($purchaseOrderItemsCount - $withGeneralInventoryCount) === 1) {
                $purchaseOrder->state = PurchaseOrderState::getValue('COMPLETED');
                $purchaseOrder->save();
            }
            
            $inventory = new Inventory();
            $inventory->item_id = $receiptEntry->item_id;
            $inventory->user_id = auth()->user()->id;
            $inventory->purchase_order_item_id = $receiptEntry->purchase_order_item_id;
            $inventory->purchase_price = $receiptEntry->cost_per_unit;
            $inventory->quantity = $receiptEntry->received_quantity;
            $inventory->purchase_date = date('Y-m-d');
            $inventory->save();
            
            $this->generateGeneralInventory($receiptEntry, GeneralInventoryType::getValue('DEBIT'),        
                $receiptEntry->received_quantity);
        });

        session()->flash('status', 'The receipt entry was added to inventory.');

        $refresh;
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
            $receiptEntries[$purchaseOrderItem->id] = $purchaseOrderItem->receiptEntry;
        }

        return view('livewire.purchase-orders.receipt-entry', compact('purchaseOrderItems', 'receiptEntries'));
    }
}
