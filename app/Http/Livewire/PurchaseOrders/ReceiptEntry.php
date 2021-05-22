<?php

namespace App\Http\Livewire\PurchaseOrders;

use App\Models\PurchaseOrder;
use App\Models\ReceiptEntry as ReceiptEntryModel;
use App\Traits\GeneralInventorable;
use App\Traits\DiscountTrait;
use Livewire\Component;
use Livewire\WithPagination;

class ReceiptEntry extends Component
{
    use DiscountTrait, GeneralInventorable, WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
    ];

    public $purchaseOrderId;

    public $messageStatus;

    protected function rules()
    {
        return [
            'purchaseOrder.invoice_number' => ['nullable']
        ];
    }

    protected function getPurchaseOrder()
    {
        $purchaseOrder = PurchaseOrder::find($this->purchaseOrderId);

        !$purchaseOrder && $purchaseOrder = new PurchaseOrder();

        return $purchaseOrder;
    }

    protected function checkPurchaseOrderItems(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrderItems = $purchaseOrder->purchaseOrderItems()
            ->whereNull('original_quantity')->get();

        foreach($purchaseOrderItems as $purchaseOrderItem) {
            $purchaseOrderItem->original_quantity = $purchaseOrderItem->quantity;
            $purchaseOrderItem->save();
        }
    }

    protected function getReceiptEntries($purchaseOrderItems)
    {
        $receiptEntries = [];

        foreach($purchaseOrderItems as $purchaseOrderItem) {
            $receiptEntries[$purchaseOrderItem->id] = $purchaseOrderItem->receiptEntry;
        }

        return $receiptEntries;
    }

    protected function isReadyForInventory(PurchaseOrder $purchaseOrder)
    {
        return !$purchaseOrder->purchaseOrderItems()
            ->whereHas('receiptEntry', function($query) {
                $query->where('is_saved', false); })->exists();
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
        $purchaseOrder = $this->getPurchaseOrder();

        $this->checkPurchaseOrderItems($purchaseOrder);

        $isReadyForInventory = $this->isReadyForInventory($purchaseOrder);

        $purchaseOrderItems = $purchaseOrder->purchaseOrderItems()->paginate(1);
        
        $receiptEntries = $this->getReceiptEntries($purchaseOrderItems);

        $this->emit('rerenderSidebar');

        return view('livewire.purchase-orders.receipt-entry', compact(
                'purchaseOrder', 'purchaseOrderItems',
                'receiptEntries', 'isReadyForInventory',
            )
        );
    }
}
