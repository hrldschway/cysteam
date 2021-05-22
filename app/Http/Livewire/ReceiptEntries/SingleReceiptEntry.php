<?php

namespace App\Http\Livewire\ReceiptEntries;

use App\Models\ReceiptEntry;
use Livewire\Component;

class SingleReceiptEntry extends Component
{
    public $receiptEntryId;

    public $sizes = [];

    public function confirm(ReceiptEntry $receiptEntry)
    {

    }

    public function setSizeTotal($total, $sizeId = 'piece')
    {
        $purchaseOrderItem = ReceiptEntry::find($this->receiptEntryId)
            ->purchaseOrderItem ?? new PurchaseOrderItem();

        $size = $purchaseOrderItem->sizes()->where('sizes.id', $sizeId)->first();

        $this->validate('size.' . $sizeId, [
            ['nullable', 'min:0', 'max:' . $purchaseOrderItem->]
        ]);

        if($size) {
            $size->pivot->total = $total
        }
    }

    public function mount($receiptEntry)
    {
        $this->receiptEntryId = $receiptEntry;

        $receiptEntry = ReceiptEntry::find($this->receiptEntryId);

        if($receiptEntry) {
            foreach($receiptEntry->sizes as $size) {
                $this->sizes[$size->id] = [
                    'id' => $size->id,
                    'total' => $size->pivot->total,
                ];
            }

            // $this->sizes['piece']['id' => 'piece', 'total' => $receiptEntry->piece_quantity]);
        }
    }

    public function render()
    {
        $receiptEntry = ReceiptEntry::find($this->receiptEntryId);

        $purchaseOrderItem = $receiptEntry->purchaseOrderItem;

        $purchaseOrder = $purchaseOrderItem->purchaseOrder;

        dump($this->sizes);

        return view('livewire.receipt-entries.single-receipt-entry', 
            compact('receiptEntry', 'purchaseOrderItem', 'purchaseOrder'));
    }
}
