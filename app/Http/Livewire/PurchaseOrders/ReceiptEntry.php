<?php

namespace App\Http\Livewire\PurchaseOrders;

use App\Enums\PurchaseOrderItemState;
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

    public $invoiceNumberStatusMessage;

    public $isFinalizable;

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

        foreach ($purchaseOrderItems as $purchaseOrderItem) {
            $purchaseOrderItem->original_quantity = $purchaseOrderItem->quantity;
            $purchaseOrderItem->save();
        }
    }

    protected function getReceiptEntries($purchaseOrderItems)
    {
        $receiptEntries = [];

        foreach ($purchaseOrderItems as $purchaseOrderItem) {
            $receiptEntries[$purchaseOrderItem->id] = $purchaseOrderItem->receiptEntry;
        }

        return $receiptEntries;
    }

    protected function isReadyForInventory(PurchaseOrder $purchaseOrder)
    {
        return !$purchaseOrder->purchaseOrderItems()
            ->whereHas('receiptEntry', function ($query) {
                $query->where('is_saved', false);
            })->exists();
    }

    protected function validateInvoiceNumber(PurchaseOrder $purchaseOrder, $value)
    {
        $this->invoiceNumberStatusMessage = 'The invoice number was added to purchase order.';

        if ($purchaseOrder->invoice_number && ($purchaseOrder->invoice_number != $value)) {
            $this->invoiceNumberStatusMessage = 'The purchase order invoice number was updated.';
        }

        if (empty($value)) {
            $this->invoiceNumberStatusMessage = 'The invoice number was removed to purchase order.';
        }
    }

    public function setInvoiceNumber($value)
    {
        $purchaseOrder = $this->getPurchaseOrder();
        $this->validateInvoiceNumber($purchaseOrder, $value);
        $purchaseOrder->invoice_number = $value;
        $purchaseOrder->save();

        $refresh;
    }

    protected function checkIsFinalizable()
    {
        $purchaseOrder = $this->getPurchaseOrder();

        $this->isFinalizable = $purchaseOrder->purchaseOrderItems()
            ->whereHas(
                'receiptEntry',
                function ($query) {
                    $query->where('is_saved', '!=', true);
                }
            )->doesntExist() && !$purchaseOrder->is_finalized;
    }

    public function finalizeReceiptEntries()
    {
        $purchaseOrder = $this->getPurchaseOrder();

        if ($this->isFinalizable) {
            $this->calculatePurchaseDiscounts($purchaseOrder);
            $purchaseOrder->is_finalized = true;
            $purchaseOrder->save();

            foreach ($purchaseOrder->purchaseOrderItems as $purchaseOrderItem) {
                if (intval($purchaseOrderItem->receiptEntry->received_quantity) === 0) {
                    $purchaseOrderItem->state = PurchaseOrderItemState::COMPLETED;
                    $purchaseOrderItem->save();
                }
            }

            session()->flash('status', 'Receipt Entries were finalized!');

            return redirect()->route('receiptEntries.receiptEntry', $purchaseOrder->id);
        } else {
            session()->flash('error', 'Unable to finalize receipt entries. Please check if the items are properly saved.');

            return redirect()->route('receiptEntries.receiptEntry', $purchaseOrder->id);
        }
    }

    public function confirm()
    {
        $this->dispatchBrowserEvent('swal:confirm');
    }

    public function saveReceiptEntry(ReceiptEntryModel $receiptEntry)
    {
        $receiptEntry->is_saved = true;
        $receiptEntry->save();

        if ($receiptEntry->received_quantity == 0) {
            $purchaseOrderItem = $receiptEntry->purchaseOrderItem;
            $purchaseOrderItem->state = PurchaseOrderItemState::COMPLETED;
            $purchaseOrderItem->save();
        }

        $this->messageStatus = 'The receipt entry was saved.';
    }

    public function mount($purchaseOrderId)
    {
        $this->purchaseOrderId = $purchaseOrderId;
    }

    public function render()
    {
        $purchaseOrder = $this->getPurchaseOrder();

        $this->checkPurchaseOrderItems($purchaseOrder);

        $isReadyForInventory = $this->isReadyForInventory($purchaseOrder);

        $purchaseOrderItems = $purchaseOrder->purchaseOrderItems()->paginate();

        $receiptEntries = $this->getReceiptEntries($purchaseOrderItems);

        $this->checkIsFinalizable();

        $isCompleted = $purchaseOrder->purchaseOrderItems()
            ->where('state', PurchaseOrderItemState::IN_PROGRESS)->doesntExist();

        return view('livewire.purchase-orders.receipt-entry', compact(
            'isCompleted',
            'purchaseOrder',
            'purchaseOrderItems',
            'receiptEntries',
            'isReadyForInventory',
        ));
    }
}
