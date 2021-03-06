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

    public ReceiptEntry $receiptEntry;

    protected function rules()
    {
        return [
            'value' => ['required', 'numeric'],
        ];
    }

    public function updatedValue($value)
    {
        $this->validate();

        $this->receiptEntry->{$this->columnName} = $value;

        if($this->columnName == 'received_quantity') {
            if($value > $this->purchaseOrderItem->quantity) {
                $value = $this->purchaseOrderItem->quantity;
                $this->receiptEntry->received_quantity = $value;
            }
            $this->receiptEntry->balance = ($this->purchaseOrderItem->quantity - $value);
            $this->receiptEntry->cost_per_unit = ($value * $this->purchaseOrderItem->discounted_price);
            $this->receiptEntry->total_cost = ($value * $this->receiptEntry->cost_per_unit);
        }

        if($this->columnName == 'cost_per_unit') {
            $this->receiptEntry->total_cost = ($this->receiptEntry->received_quantity * $value);
        }

        $this->receiptEntry->save();

        return redirect()->route('receiptEntries.receiptEntry', $this->purchaseOrderItem->purchaseOrder->id);
    }

    public function mount($receiptEntryId, $columnName, $value)
    {
        $this->receiptEntry = ReceiptEntry::find($receiptEntryId);
        $this->columnName = $columnName;
        $this->value = $value;
        $this->purchaseOrderItem = $this->receiptEntry->purchaseOrderItem;
    }

    public function render()
    {
        return view('livewire.purchase-orders.receipt-entry-data');
    }
}
