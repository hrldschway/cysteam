<?php

namespace App\Http\Livewire\ReceiptEntries;

use App\Enums\PurchaseOrderItemState;
use App\Models\PurchaseOrderItem;
use App\Models\ReceiptEntry;
use Livewire\Component;
use Illuminate\Support\Str;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class SingleReceiptEntry extends Component
{
    use LivewireAlert;

    public $receiptEntryId;

    public $sizes;

    public $sizeErrorMessage;

    public $sizeStatusMessage;

    public $receivedQuantity;

    public $sizeId;

    protected function getListeners()
    {
        return [
            'refreshReceiptEntry',
            'saveReceiptEntry'
        ];
    }

    protected function getReceiptEntry()
    {
        return ReceiptEntry::find($this->receiptEntryId);
    }

    protected function assignSize($sizeId, $total)
    {
        $this->sizes[$sizeId] = [
            'id' => $sizeId,
            'total' => round($total, 3),
        ];
    }

    protected function assignSizeStatusMessage(
        ReceiptEntry $receiptEntry,
        $sizeId,
        $receiptEntrySize = null,
        $purchaseOrderItemSize = null
    ) {
        if ($receiptEntry->piece_quantity > $receiptEntry->purchaseOrderItem->piece_quantity) {
            $this->sizeStatusMessage[$sizeId] = 'The received quantity is greater than the ordered quantity.';
        }

        if ($receiptEntrySize && $purchaseOrderItemSize) {
            if ($receiptEntrySize->pivot->total > $purchaseOrderItemSize->pivot->total) {
                $this->sizeStatusMessage[$sizeId] = 'The received quantity is greater than the ordered quantity.';
            }
        }
    }

    protected function getReceiptEntrySizes(ReceiptEntry $receiptEntry, PurchaseOrderItem $purchaseOrderItem)
    {
        foreach ($receiptEntry->sizes as $size) {
            $currentSize = $purchaseOrderItem->sizes()->where('sizes.id', $size->id)->first();

            $this->assignSizeStatusMessage($receiptEntry, $size->id, $size, $currentSize);
            $this->assignSize($size->id, object_get($size->pivot, 'total', null));
        }

        $this->assignSizeStatusMessage($receiptEntry, 'piece');
        $this->assignSize('piece', $receiptEntry->piece_quantity);
    }

    protected function validateSizeQuantity($sizeId, $total)
    {
        empty($total) && $total = 0;

        $receiptEntry = $this->getReceiptEntry();

        $purchaseOrderItem = $receiptEntry->purchaseOrderItem ?? new PurchaseOrderItem();

        $size = $purchaseOrderItem->sizes()->where('sizes.id', $sizeId)->first();

        $maximumQuantity = $size ? $size->pivot->total : $purchaseOrderItem->piece_quantity;

        $sizeName = 'piece';

        if ($size && $sizeId != 'piece') {
            $sizeName = $maximumQuantity > 1 ? Str::plural(strtolower($size->name))
                : strtolower($size->name);
        }

        $this->sizeErrorMessage[$sizeId] = null;
        $this->sizeStatusMessage[$sizeId] = null;

        if ($total < 0) {
            $this->sizeErrorMessage[$sizeId] = 'The received quantity must be greater or equal to zero.';
        } elseif (!preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $total) && !is_numeric($total)) {
            $this->sizeErrorMessage[$sizeId] = 'The received quantity must be a number.';
        }

        if (($size && $total > $size->pivot->total)
            || ($sizeId == 'piece' && $total > $purchaseOrderItem->piece_quantity)
        ) {
            $this->sizeStatusMessage[$sizeId] = 'The received quantity is greater than the ordered quantity.';
        }
    }

    public function refreshReceiptEntry()
    {
        $this->emitUp('refreshReceiptEntries');
        $refresh;
    }

    public function confirm($receiptEntryId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['receiptEntryId' => $receiptEntryId]);
    }

    public function setSizeTotal($total, $sizeId = 'piece')
    {
        empty($total) && $total = 0;

        $receiptEntry = $this->getReceiptEntry();

        $this->validateSizeQuantity($sizeId, $total);

        $this->receivedQuantity = $total;

        $this->sizeId = $sizeId;

        $receiptEntry->is_saved = false;

        $receiptEntry->save();
    }

    public function confirmSaveReceiptEntry()
    {
        if ($this->receivedQuantity) {
            $this->saveReceiptEntry();
        } else {
            return $this->alert('warning', 'No Received Quantity', [
                'position' => 'center',
                'timer' => '',
                'toast' => false,
                'text' => 'The receipt entry don\'t have a received quantity. Continue?',
                'showConfirmButton' => true,
                'onConfirmed' => 'saveReceiptEntry',
                'showCancelButton' => true,
                'onDismissed' => '',
                'cancelButtonText' => 'No',
                'confirmButtonText' => 'Yes',
            ]);
        }
    }

    public function saveReceiptEntry()
    {
        $receiptEntry = $this->getReceiptEntry();

        foreach ($this->sizes as $key => $size) {
            $selectedSize = $receiptEntry->sizes()->where('sizes.id', $size['id'])->first();
            if (empty($size['total']) || !is_numeric($size['total'])) {
                $size['total'] = 0;
                $this->sizes[$key]['total'] = 0;
            }
            $this->validateSizeQuantity($size['id'], $size['total']);

            if (empty($this->sizeErrorMessage[$size['id']])) {
                if ($selectedSize) {
                    if ($selectedSize->pivot->total > $size['total']) {
                        $receiptEntry->received_quantity -= $selectedSize->quantity
                            * ($selectedSize->pivot->total - $size['total']);
                    } elseif ($selectedSize->pivot->total < $size['total']) {
                        $receiptEntry->received_quantity += $selectedSize->quantity
                            * ($size['total'] - $selectedSize->pivot->total);
                    }
                    $receiptEntry->balance = $receiptEntry->purchaseOrderItem->original_quantity
                        - $receiptEntry->received_quantity;

                    $selectedSize->pivot->total = $size['total'];
                    $selectedSize->pivot->save();
                } elseif ($this->sizeId = 'piece') {
                    $receiptEntry->received_quantity = $receiptEntry->total_size_quantity + $size['total'];
                    $receiptEntry->balance = $receiptEntry->purchaseOrderItem->original_quantity
                        - $receiptEntry->received_quantity;
                }

                $receiptEntry->purchaseOrderItem->quantity = $receiptEntry->received_quantity;
                $receiptEntry->purchaseOrderItem->save();
            }
        }

        if (!$this->receivedQuantity) {
            $purchaseOrderItem = $receiptEntry->purchaseOrderItem;
            $purchaseOrderItem->state = PurchaseOrderItemState::COMPLETED;
            $purchaseOrderItem->save();
        }

        $receiptEntry->is_saved = true;
        $receiptEntry->save();
        $this->refreshReceiptEntry();
    }

    public function mount($receiptEntry)
    {
        $this->receiptEntryId = $receiptEntry;
        $this->sizes = [];
        $this->sizeErrorMessage = [];
        $this->sizeStatusMessage = [];

        $receiptEntry = $this->getReceiptEntry();

        if ($receiptEntry) {
            $this->getReceiptEntrySizes($receiptEntry, $receiptEntry->purchaseOrderItem);
        }
    }

    public function render()
    {
        $receiptEntry = $this->getReceiptEntry();

        $purchaseOrderItem = $receiptEntry->purchaseOrderItem;

        $purchaseOrder = $purchaseOrderItem->purchaseOrder;

        return view('livewire.receipt-entries.single-receipt-entry',
            compact('receiptEntry', 'purchaseOrderItem', 'purchaseOrder')
        );
    }
}
