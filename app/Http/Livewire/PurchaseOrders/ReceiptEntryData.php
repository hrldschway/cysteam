<?php

namespace App\Http\Livewire\PurchaseOrders;

use App\Models\PurchaseOrderItem;
use App\Models\ReceiptEntry;
use Livewire\Component;

class ReceiptEntryData extends Component
{
    public PurchaseOrderItem $purchaseOrderItem;

    public $columnName;

    public $value;

    public $sizeId;
    
    public $page = 1;

    public ReceiptEntry $receiptEntry;

    protected function rules()
    {
        return [
            'value' => ['required', 'numeric', 'min:0'],
        ];
    }

    public function updatedValue($value)
    {
        $value < 0 && $this->value = 0;

        if($this->columnName == 'size') {
            if($this->sizeId != 'piece') {
                $selectedSize = $this->receiptEntry->purchaseOrderItem->sizes()->where('sizes.id', $this->sizeId)->firstOrFail();

                if($value >= $selectedSize->pivot->total) {
                    $this->value = $selectedSize->pivot->total;
                }
            } else {
                if($value >= $this->receiptEntry->purchaseOrderItem->piece_quantity) {
                    $this->value = $this->receiptEntry->purchaseOrderItem->piece_quantity;
                }
            }
        }

        $this->validate();

        if($this->columnName == 'size') {
            if($this->sizeId != 'piece') {

                $selectedSize = $this->receiptEntry->sizes()->where('sizes.id', $this->sizeId)->first();

                if($selectedSize->pivot->total > $this->value) {
                    $this->receiptEntry->received_quantity -= $selectedSize->quantity 
                        * ($selectedSize->pivot->total - $this->value);
                } elseif($selectedSize->pivot->total < $this->value) {
                    $this->receiptEntry->received_quantity += $selectedSize->quantity 
                        * ($this->value - $selectedSize->pivot->total);
                }
                $this->purchaseOrderItem->quantity = $this->receiptEntry->received_quantity;
                $this->purchaseOrderItem->save();
                $this->receiptEntry->save();
                $selectedSize->pivot->total = $this->value;
                $selectedSize->pivot->save();
            } else {
                $totalSizeQuantity = 0;
                foreach($this->receiptEntry->sizes as $size) {
                    $totalSizeQuantity += ($size->quantity * object_get($size->pivot, 'total', 1));
                }
                $totalSizeQuantity += $this->value;
                $this->receiptEntry->received_quantity = $totalSizeQuantity;
                $this->purchaseOrderItem->quantity = $this->receiptEntry->received_quantity;
                $this->purchaseOrderItem->save();
                $this->receiptEntry->save();
            }
        } else {
            $this->receiptEntry->{$this->columnName} = $value;

            if($this->columnName == 'received_quantity') {
                $this->purchaseOrderItem->quantity = $value;
                
                if($value > $this->purchaseOrderItem->original_quantity) {
                    $value = $this->purchaseOrderItem->original_quantity;
                    $this->receiptEntry->received_quantity = $value;
                }

                $this->receiptEntry->balance = ($this->purchaseOrderItem->original_quantity - $value);
                $this->receiptEntry->cost_per_unit = $this->purchaseOrderItem->discounted_price;
                $this->receiptEntry->total_cost = ($value * $this->receiptEntry->cost_per_unit);
            }
            
            if($this->columnName == 'cost_per_unit') {
                $this->receiptEntry->total_cost = ($this->receiptEntry->received_quantity * $value);
            }
            $this->receiptEntry->save();
        }

        return redirect()->route('receiptEntries.receiptEntry', ['purchaseOrder' => 
            $this->purchaseOrderItem->purchaseOrder->id, 'page' => $this->page]);
    }

    public function mount($receiptEntryId, $columnName, $value, $sizeId = 'piece', $page)
    {
        $this->receiptEntry = ReceiptEntry::find($receiptEntryId);
        $this->columnName = $columnName;
        $this->value = $value;
        $this->sizeId = $sizeId;
        $this->purchaseOrderItem = $this->receiptEntry->purchaseOrderItem;
        $this->page = $page;
    }

    public function render()
    {
        return view('livewire.purchase-orders.receipt-entry-data');
    }
}
