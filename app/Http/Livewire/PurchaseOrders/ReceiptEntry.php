<?php

namespace App\Http\Livewire\PurchaseOrders;

use App\Enums\PurchaseOrderItemState;
use App\Enums\PurchaseOrderState;
use App\Models\PurchaseOrder;
use App\Traits\GeneralInventorable;
use App\Traits\DiscountTrait;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class ReceiptEntry extends Component
{
    use LivewireAlert;
    use DiscountTrait, GeneralInventorable, WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
    ];

    public $purchaseOrderId;

    public $messageStatus;

    public $invoiceNumberStatusMessage;

    public $isFinalizable;

    protected function getListeners()
    {
        return [
            'completePurchaseOrder',
            'finalizeReceiptEntries',
            'refreshReceiptEntries'
        ];
    }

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

    public function refreshReceiptEntries()
    {
        $this->mount($this->purchaseOrderId);
        $this->render();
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

        $this->isFinalizable = $purchaseOrder->receiptEntries()->where('is_saved', false)
            ->doesntExist() && !$purchaseOrder->is_finalized;
    }

    public function finalizeReceiptEntries()
    {
        $purchaseOrder = $this->getPurchaseOrder();

        if ($this->isFinalizable) {
            $this->calculatePurchaseDiscounts($purchaseOrder);

            $purchaseOrder->is_finalized = true;
            $purchaseOrder->save();

            return $this->alert('success', "Finalized successfully", [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The receipt entries were finalized.',
            ]);
        } else {
            return $this->alert('error', "Failed to finalize", [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Unable to finalize receipt entries. Please check if the items are properly saved.',
            ]);
        }
    }

    public function confirm()
    {
        return $this->alert('warning', 'Are you sure?', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'showConfirmButton' => true,
            'onConfirmed' => 'finalizeReceiptEntries',
            'showDenyButton' => false,
            'onDenied' => '',
            'text' => 'Do you really want to finalize the receipt entries?',
            'denyButtonText' => 'No',
            'confirmButtonText' => 'Yes',
            'showCancelButton' => true,
            'onDismissed' => '',
            'cancelButtonText' => 'No',
        ]);
    }

    public function confirmCompletePurchaseOrder()
    {
        $this->alert('info', 'Complete Purchase Order?', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'text' => 'You will not be able to make any adjustments after completion? Continue?',
            'showConfirmButton' => true,
            'onConfirmed' => 'completePurchaseOrder',
            'showCancelButton' => true,
            'onDismissed' => '',
        ]);
    }

    public function completePurchaseOrder()
    {
        if ($purchaseOrder = $this->getPurchaseOrder()) {
            $purchaseOrder->state = PurchaseOrderState::COMPLETED;
            $purchaseOrder->save();

            $this->alert('success', 'Purchase Order', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The purchase order is now completed.',
                'showConfirmButton' => false,
                'onConfirmed' => '',
                'showCancelButton' => false,
                'onDismissed' => '',
            ]);
        }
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
