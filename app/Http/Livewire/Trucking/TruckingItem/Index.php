<?php

namespace App\Http\Livewire\Trucking\TruckingItem;

use App\Enums\GeneralInventoryType;
use App\Models\Trucking;
use App\Models\TruckingItem;
use Livewire\Component;
use Livewire\WithPagination;
use App\Traits\GeneralInventorable;
use App\Traits\TruckingItemEndingInventoryTrait;

class Index extends Component
{
    use WithPagination, GeneralInventorable, TruckingItemEndingInventoryTrait;

    protected $paginationTheme = 'bootstrap';

    public $truckingId;

    public function endTrucking($truckingItemId)
    {
        $truckingItem = TruckingItem::find($truckingItemId);

        $truckingItem->is_ended = true;

        $truckingItem->save();

        $endingQuantity = abs($truckingItem->ending_inventory);

        $this->generateGeneralInventory($truckingItem, GeneralInventoryType::DEBIT());

        if ($truckingItem->ending_inventory > 0) {
            $this->return($endingQuantity, $truckingItem->inventories);
        }

        $refresh;
    }

    public function confirm($truckingItemId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['truckingItemId' => $truckingItemId]);
    }

    public function mount($truckingId)
    {
        $this->truckingId = $truckingId;
    }

    public function render()
    {
        $trucking = Trucking::find($this->truckingId);
        $trucking->is_closed = 1;
        $trucking->save();

        $truckingItems = $trucking->truckingItems()->paginate();
        
        return view('livewire.trucking.trucking-item.index', compact('trucking', 'truckingItems'));
    }
}
