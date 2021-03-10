<?php

namespace App\Http\Livewire\Trucking\TruckingItem;

use App\Models\Trucking;
use App\Models\TruckingItem;
use Livewire\Component;

class TruckingItemData extends Component
{
    public $columnName;

    public $value;

    public TruckingItem $truckingItem;

    public $truckingId;

    protected function rules()
    {
        return [
            'value' => ['required', 'numeric'],
        ];
    }

    public function updatedValue($value)
    {
        $this->validate();

        $this->truckingItem->{$this->columnName} = $value;

        if($this->columnName == 'actual_quantity') {
            $this->truckingItem->ending_inventory = ($this->truckingItem->quantity - $value);
        }

        $this->truckingItem->save();

        $trucking = Trucking::find($this->truckingId);

        return redirect()->route('truckings.endingInventory', $trucking->id);
    }

    public function mount($truckingItemId, $columnName, $value, $truckingId)
    {
        $this->truckingItem = TruckingItem::find($truckingItemId);
        $this->columnName = $columnName;
        $this->value = $value;
        $this->truckingId = $truckingId;
    }

    public function render()
    {
        return view('livewire.trucking.trucking-item.trucking-item-data');
    }
}
