<?php

namespace App\Http\Livewire\Trucking\TruckingItem;

use App\Models\Trucking;
use App\Models\TruckingItem;
use Livewire\Component;

class TruckingItemData extends Component
{
    public $columnName;

    public $value;

    public $truckingItemId;

    public $truckingId;

    public $page = 1;

    public $sortBy;

    public $search;

    protected function rules()
    {
        return [
            'value' => ['required', 'numeric'],
        ];
    }

    public function updatedValue($value)
    {
        $this->validate();

        $truckingItem = TruckingItem::find($this->truckingItemId);

        $trucking = Trucking::find($this->truckingId);

        if ($this->sortBy == 'item-asc' || $this->sortBy == 'item-desc') {
            $truckingItem = $trucking->truckingItems()->where('item_id', $this->truckingItemId)->first();
        }

        $truckingItem->{$this->columnName} = $value;

        if($this->columnName == 'ending_inventory') {
            $truckingItem->actual_quantity = ($truckingItem->quantity - $value);
        }

        $truckingItem->save();

        $trucking = Trucking::find($this->truckingId);

        return redirect()->route('truckings.endingInventory', ['trucking' => $trucking->id, 'sortBy' => $this->sortBy, 'search' => $this->search, 'page' => $this->page]);
    }

    public function mount($truckingItemId, $columnName, $value, $truckingId, $sortBy, $search = '', $page)
    {
        $this->truckingItemId = $truckingItemId;
        $this->columnName = $columnName;
        $this->value = $value ?? 0;
        $this->truckingId = $truckingId;
        $this->sortBy = $sortBy;
        $this->page = $page;
        $this->search = $search;
    }

    public function render()
    {
        return view('livewire.trucking.trucking-item.trucking-item-data');
    }
}
