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

    public function saveReceiptEntry($receiptEntryId)
    {
        $receiptEntry = ReceiptEntryModel::find($receiptEntryId);
        $receiptEntry->is_saved = 1;
        $receiptEntry->save();
        $this->messageStatus = 'The receipt entry was saved.';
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

        return view('livewire.purchase-orders.receipt-entry', compact('purchaseOrderItems'));
    }
}
