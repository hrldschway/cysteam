<?php

namespace App\Http\Livewire\PurchaseOrders;

use App\Enums\PurchaseOrderItemState;
use App\Enums\PurchaseOrderState;
use App\Models\File;
use App\Models\PayableTransaction;
use App\Models\PurchaseOrder;
use App\Models\ReceiptEntryInventory;
use App\Traits\GeneralInventorable;
use App\Traits\DiscountTrait;
use Illuminate\Support\Arr;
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
            'refreshReceiptEntries',
            'refresh' => '$refresh',
            'saveFile',
            'deleteFile',
            'revertPurchaseOrder'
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
            'reverseButtons' => true,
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
            'reverseButtons' => true,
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

    public function edit($fileId)
    {
        $this->alert('warning', 'Update File Name', [
            'showConfirmButton' => true,
            'position' => 'center',
            'toast' => false,
            'showCancelButton' => true,
            'reverseButtons' => true,
            'confirmButtonText' => 'Save',
            'onConfirmed' => 'saveFile',
            'input' => 'text',
            'inputLabel' => 'Amount',
            'inputValue' => object_get(File::find($fileId), 'name'),
            'allowOutsideClick' => false,
            'timer' => null,
            'data' => ['fileId' => $fileId],
        ]);
    }

    public function saveFile($data)
    {
        $file = File::firstOrNew([
            'id' => Arr::get($data, 'data.fileId')
        ]);

        $messageStatus = 'File has been created.';
        if ($file->id) {
            $messageStatus = 'File has been updated.';
        }

        $file->fill([
            'purchase_order_id' => $this->purchaseOrderId,
            'name' => Arr::get($data, 'value')
        ]);
        
        $file->save();

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $messageStatus,
        ]);
    }

    public function delete(File $file)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete File',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteFile',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['file' => $file->id]
        ]);
    }

    public function deleteFile($data)
    {
        if ($file = File::find(Arr::get($data, 'data.file'))) {
            $file->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The file has been deleted.',
            ]);
        }
    }

    public function revert(PurchaseOrder $purchaseOrder)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Revert Completed Purchase Order',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'revertPurchaseOrder',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'CONFIRM',
            'reverseButtons' => true,
            'data' => ['purchaseOrder' => $purchaseOrder->id]
        ]);
    }

    public function revertPurchaseOrder($data)
    {
        if ($purchaseOrder = PurchaseOrder::find(Arr::get($data, 'data.purchaseOrder'))) {
            $hasNoReceiptEntryInventory = ReceiptEntryInventory::
                whereIn('purchase_order_item_id', $purchaseOrder->purchaseOrderItems()->select('id')->pluck('id'))
                    ->doesntExist();

            $hasNoPayable = PayableTransaction::where('source_type', PurchaseOrder::class)
                ->where('source_id', $purchaseOrder->id)
                    ->doesntExist();
            if ($hasNoReceiptEntryInventory && $hasNoPayable) {
                $purchaseOrder->state = PurchaseOrderState::IN_PROGRESS;
                $purchaseOrder->save();

                $this->alert('success', '', [
                    'position' => 'center',
                    'timer' => 3000,
                    'toast' => false,
                    'text' => 'The completed purchase order was successfully reverted.',
                ]);
            } else {
                $this->alert('warning', '', [
                    'position' => 'center',
                    'timer' => null,
                    'toast' => false,
                    'showCancelButton' => true,
                    'cancelButtonText' => 'Close',
                    'text' => 'Please note that purchase orders sent to Payables or Inventories cannot be modified or canceled after submission. Please review all details carefully before proceeding.',
                ]);
            }
        }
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

        $supportingFiles = File::select('id', 'name', 'url', 'data')
            ->where('file_id', $purchaseOrder->id)
            ->where('file_type', get_class($purchaseOrder))
            ->get();

        $supportingFiles->map(function ($file) {
            if (is_string($file->data)) {
                $file->data = json_decode($file->data, true);
            } elseif (!is_array($file->data)) {
                $file->data = [];
            }
            return $file;
        });

        $hasNoReceiptEntryInventory = ReceiptEntryInventory::
            whereIn('purchase_order_item_id', $purchaseOrder->purchaseOrderItems()->select('id')->pluck('id'))
                ->doesntExist();

        $hasNoPayable = PayableTransaction::where('source_type', PurchaseOrder::class)
            ->where('source_id', $purchaseOrder->id)
                ->doesntExist();

        return view('livewire.purchase-orders.receipt-entry', compact(
            'isCompleted',
            'purchaseOrder',
            'purchaseOrderItems',
            'receiptEntries',
            'isReadyForInventory',
            'supportingFiles',
            'hasNoReceiptEntryInventory',
            'hasNoPayable'
        ));
    }
}
