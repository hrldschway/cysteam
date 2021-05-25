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

    protected function assignSize($sizeId, $total)
    {
        $this->sizes[$sizeId] = [
            'id' => $sizeId,
            'total' => $total,
        ];
    }

    protected function getReceiptEntrySizes(ReceiptEntry $receiptEntry)
    {
        foreach($receiptEntry->sizes as $size) {
            $this->assignSize($size->id, object_get($size->pivot, 'total', null));
        }

        $this->assignSize('piece', $receiptEntry->piece_quantity);
    }

    protected function validateSizeQuantity($sizeId, $total)
    {
        $receiptEntry = ReceiptEntry::find($this->receiptEntryId);

        $purchaseOrderItem = $receiptEntry->purchaseOrderItem ?? new PurchaseOrderItem();

        $size = $purchaseOrderItem->sizes()->where('sizes.id', $sizeId)->first();

        $maximumQuantity = $size ? $size->pivot->total : $purchaseOrderItem->piece_quantity;

        $sizeName = 'piece';
        
        if($size && $sizeId != 'piece') {
            $sizeName = $maximumQuantity > 1 ? Str::plural(strtolower($size->name)) 
            : strtolower($size->name);
        }

        $sizeErrorMessage = null;

        if($total < 0) {
            $sizeErrorMessage = 'The quantity must be greater or equal to zero.';
        } elseif(!preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $total) && !is_numeric($total)) {
            $sizeErrorMessage = 'The quantity must be a number.';
        } elseif(($size && $total > $size->pivot->total) 
            || ($sizeId == 'piece' && $total > $purchaseOrderItem->piece_quantity)) {
            $sizeErrorMessage = 'The quantity must not be greater than ' 
                . $maximumQuantity . ' ' . $sizeName . '.';
        }

        return $sizeErrorMessage;
    }

    public function confirm($receiptEntryId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['receiptEntryId' => $receiptEntryId]);
    }

    public function setSizeTotal($total, $sizeId = 'piece')
    {
        $receiptEntry = ReceiptEntry::find($this->receiptEntryId);

        $selectedSize = $receiptEntry->sizes()->where('sizes.id', $sizeId)->first();
        
        $this->sizeErrorMessage[$sizeId] = $this->validateSizeQuantity($sizeId, $total);

        if(empty($this->sizeErrorMessage[$sizeId])) {
            if($selectedSize) {
                if($selectedSize->pivot->total > $total) {
                    $receiptEntry->received_quantity -= $selectedSize->quantity 
                        * ($selectedSize->pivot->total - $total);
                } elseif($selectedSize->pivot->total < $total) {
                    $receiptEntry->received_quantity += $selectedSize->quantity 
                        * ($total - $selectedSize->pivot->total);
                }
                $receiptEntry->balance = $receiptEntry->purchaseOrderItem->original_quantity 
                    - $receiptEntry->received_quantity;
                $receiptEntry->save();

                $selectedSize->pivot->total = $total;
                $selectedSize->pivot->save();
            } elseif($sizeId = 'piece') {
                $receiptEntry->received_quantity = $receiptEntry->total_size_quantity + $total;
                $receiptEntry->balance = $receiptEntry->purchaseOrderItem->original_quantity 
                    - $receiptEntry->received_quantity;
                $receiptEntry->save();
            }

            $receiptEntry->purchaseOrderItem->quantity = $receiptEntry->received_quantity;
            $receiptEntry->purchaseOrderItem->save();
        }
    }

    public function mount($receiptEntry)
    {
        $this->receiptEntryId = $receiptEntry;
        $this->size = [];
        $this->sizeErrorMessage = [];

        $receiptEntry = ReceiptEntry::find($this->receiptEntryId);

        if($receiptEntry) {
            $this->getReceiptEntrySizes($receiptEntry);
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
