<?php

namespace App\Http\Livewire\ReceiptEntries;

use App\Models\PurchaseOrderItem;
use App\Models\ReceiptEntry;
use Livewire\Component;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class SingleReceiptEntry extends Component
{
    public $receiptEntryId;

    public $sizes;

    public $sizeErrorMessage;

    public $sizeStatusMessage;

    public $receivedPieceQuantity;

    public $receivedSizeQuantity;

    public $sizeId;

    protected function assignSize($sizeId, $total)
    {
        $this->sizes[$sizeId] = [
            'id' => $sizeId,
            'total' => $total,
        ];
    }

    protected function assignSizeStatusMessage(ReceiptEntry $receiptEntry,
        $sizeId, $receiptEntrySize = null, $purchaseOrderItemSize = null)
    {
        if($receiptEntry->piece_quantity > $receiptEntry->purchaseOrderItem->piece_quantity) {
            $this->sizeStatusMessage[$sizeId] = 'The received quantity is greater than the ordered quantity.';
        }

        if($receiptEntrySize && $purchaseOrderItemSize) {
            if($receiptEntrySize->pivot->total > $purchaseOrderItemSize->pivot->total) {
                $this->sizeStatusMessage[$sizeId] = 'The received quantity is greater than the ordered quantity.';
            }
        }
    }

    protected function getReceiptEntrySizes(ReceiptEntry $receiptEntry, PurchaseOrderItem $purchaseOrderItem)
    {
        foreach($receiptEntry->sizes as $size) {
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

        $receiptEntry = ReceiptEntry::find($this->receiptEntryId);

        $purchaseOrderItem = $receiptEntry->purchaseOrderItem ?? new PurchaseOrderItem();

        $size = $purchaseOrderItem->sizes()->where('sizes.id', $sizeId)->first();

        $maximumQuantity = $size ? $size->pivot->total : $purchaseOrderItem->piece_quantity;

        $sizeName = 'piece';

        if($size && $sizeId != 'piece') {
            $sizeName = $maximumQuantity > 1 ? Str::plural(strtolower($size->name))
            : strtolower($size->name);
        }

        $this->sizeErrorMessage[$sizeId] = null;
        $this->sizeStatusMessage[$sizeId] = null;

        if($total < 0) {
            $this->sizeErrorMessage[$sizeId] = 'The received quantity must be greater or equal to zero.';
        } elseif(!preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $total) && !is_numeric($total)) {
            $this->sizeErrorMessage[$sizeId] = 'The received quantity must be a number.';
        }

        if(($size && $total > $size->pivot->total)
            || ($sizeId == 'piece' && $total > $purchaseOrderItem->piece_quantity)) {
            $this->sizeStatusMessage[$sizeId] = 'The received quantity is greater than the ordered quantity.';
        }
    }

    public function confirm($receiptEntryId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['receiptEntryId' => $receiptEntryId]);
    }

    // public function setSizeTotal($total, $sizeId = 'piece')
    // {
    //     empty($total) && $total = 0;

    //     $receiptEntry = ReceiptEntry::find($this->receiptEntryId);

    //     $selectedSize = $receiptEntry->sizes()->where('sizes.id', $sizeId)->first();

    //     $this->validateSizeQuantity($sizeId, $total);

    //     if(empty($this->sizeErrorMessage[$sizeId])) {
    //         if($selectedSize) {
    //             if($selectedSize->pivot->total > $total) {
    //                 $receiptEntry->received_quantity -= $selectedSize->quantity
    //                     * ($selectedSize->pivot->total - $total);
    //             } elseif($selectedSize->pivot->total < $total) {
    //                 $receiptEntry->received_quantity += $selectedSize->quantity
    //                     * ($total - $selectedSize->pivot->total);
    //             }
    //             $receiptEntry->balance = $receiptEntry->purchaseOrderItem->original_quantity
    //                 - $receiptEntry->received_quantity;
    //             $receiptEntry->save();

    //             $selectedSize->pivot->total = $total;
    //             $selectedSize->pivot->save();
    //         } elseif($sizeId = 'piece') {
    //             $receiptEntry->received_quantity = $receiptEntry->total_size_quantity + $total;
    //             $receiptEntry->balance = $receiptEntry->purchaseOrderItem->original_quantity
    //                 - $receiptEntry->received_quantity;
    //             $receiptEntry->save();
    //         }

    //         $receiptEntry->purchaseOrderItem->quantity = $receiptEntry->received_quantity;
    //         $receiptEntry->purchaseOrderItem->save();
    //     }
    // }

    public function setSizeTotal($total, $sizeId = 'piece')
    {
        empty($total) && $total = 0;

        $receiptEntry = ReceiptEntry::find($this->receiptEntryId);

        // $selectedSize = $receiptEntry->sizes()->where('sizes.id', $sizeId)->first();

        $this->validateSizeQuantity($sizeId, $total);

        if ($sizeId == 'piece') {
          $this->receivedPieceQuantity = $total;
        } else {
          $this->receivedSizeQuantity = $total;
        }

        // $this->receivedQuantity = $total;

        $this->sizeId = $sizeId;

        $receiptEntry->is_saved = false;

        $receiptEntry->save();

        // if(empty($this->sizeErrorMessage[$sizeId])) {
        //     if($selectedSize) {
        //         if($selectedSize->pivot->total > $total) {
        //             $receiptEntry->received_quantity -= $selectedSize->quantity
        //                 * ($selectedSize->pivot->total - $total);
        //         } elseif($selectedSize->pivot->total < $total) {
        //             $receiptEntry->received_quantity += $selectedSize->quantity
        //                 * ($total - $selectedSize->pivot->total);
        //         }
        //         $receiptEntry->balance = $receiptEntry->purchaseOrderItem->original_quantity
        //             - $receiptEntry->received_quantity;
        //         $receiptEntry->save();

        //         $selectedSize->pivot->total = $total;
        //         $selectedSize->pivot->save();
        //     } elseif($sizeId = 'piece') {
        //         $receiptEntry->received_quantity = $receiptEntry->total_size_quantity + $total;
        //         $receiptEntry->balance = $receiptEntry->purchaseOrderItem->original_quantity
        //             - $receiptEntry->received_quantity;
        //         $receiptEntry->save();
        //     }

        //     $receiptEntry->purchaseOrderItem->quantity = $receiptEntry->received_quantity;
        //     $receiptEntry->purchaseOrderItem->save();
        // }
    }

    public function saveReceiptEntry()
    {
        $receiptEntry = ReceiptEntry::find($this->receiptEntryId);

        $selectedSize = $receiptEntry->sizes()->where('sizes.id', $this->sizeId)->first();

        if ($this->sizeId == 'piece') {
          $this->validateSizeQuantity($this->sizeId, $this->receivedPieceQuantity);
        } else {
          $this->validateSizeQuantity($this->sizeId, $this->receivedSizeQuantity);
        }

        // $this->validateSizeQuantity($this->sizeId, $this->receivedQuantity);

        if(empty($this->sizeErrorMessage[$this->sizeId])) {
            if($selectedSize) {
                if($selectedSize->pivot->total > $this->receivedSizeQuantity) {
                    $receiptEntry->received_quantity -= $selectedSize->quantity
                        * ($selectedSize->pivot->total - $this->receivedSizeQuantity);
                } elseif($selectedSize->pivot->total < $this->receivedSizeQuantity) {
                    $receiptEntry->received_quantity += $selectedSize->quantity
                        * ($this->receivedSizeQuantity - $selectedSize->pivot->total);
                }
                $receiptEntry->balance = $receiptEntry->purchaseOrderItem->original_quantity
                    - $receiptEntry->received_quantity;
                // $receiptEntry->save();

                $selectedSize->pivot->total = $this->receivedSizeQuantity;
                $selectedSize->pivot->save();
            } elseif($this->sizeId = 'piece') {
                $receiptEntry->received_quantity = $receiptEntry->total_size_quantity + $this->receivedPieceQuantity;
                $receiptEntry->balance = $receiptEntry->purchaseOrderItem->original_quantity
                    - $receiptEntry->received_quantity;
                // $receiptEntry->save();
            }

            $receiptEntry->purchaseOrderItem->quantity = $receiptEntry->received_quantity;
            $receiptEntry->purchaseOrderItem->save();
        }

      $receiptEntry->is_saved = true;

      $receiptEntry->save();
    }

    public function mount($receiptEntry)
    {
        $this->receiptEntryId = $receiptEntry;
        $this->sizes = [];
        $this->sizeErrorMessage = [];
        $this->sizeStatusMessage = [];

        $receiptEntry = ReceiptEntry::find($this->receiptEntryId);

        if($receiptEntry) {
            $this->getReceiptEntrySizes($receiptEntry, $receiptEntry->purchaseOrderItem);
        }
    }

    public function render()
    {
        $receiptEntry = ReceiptEntry::find($this->receiptEntryId);

        $purchaseOrderItem = $receiptEntry->purchaseOrderItem;

        $purchaseOrder = $purchaseOrderItem->purchaseOrder;

        return view('livewire.receipt-entries.single-receipt-entry',
            compact('receiptEntry', 'purchaseOrderItem', 'purchaseOrder'));
    }
}
