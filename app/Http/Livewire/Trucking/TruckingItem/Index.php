<?php

namespace App\Http\Livewire\Trucking\TruckingItem;

use App\Enums\GeneralInventoryType;
use App\Models\Trucking;
use App\Models\TruckingItem;
use Livewire\Component;
use App\Traits\GeneralInventorable;
use App\Traits\TruckingItemEndingInventoryTrait;
use Livewire\WithPagination;

class Index extends Component
{
    use GeneralInventorable, WithPagination, TruckingItemEndingInventoryTrait;

    protected $paginationTheme = 'bootstrap';

    public $truckingId;

    public function endTrucking($truckingItemId, $page)
    {
        $truckingItem = TruckingItem::find($truckingItemId);

        $truckingItem->is_ended = true;

        $truckingItem->save();

        $endingQuantity = abs($truckingItem->ending_inventory);

        $this->generateGeneralInventory($truckingItem, GeneralInventoryType::DEBIT());
        
        $this->return($truckingItem->quantity, $truckingItem->inventories);

        return redirect()->route('truckings.endingInventory', ['trucking' => $this->truckingId, 'page' => $page]);
    }
    
    public function confirm($truckingItemId, $page)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['truckingItemId' => $truckingItemId, 'page' => $page]);
    }

    public function mount($truckingId)
    {
        $this->truckingId = $truckingId;
    }

    public function render(TruckingItem $truckingItem)
    {
        $trucking = Trucking::find($this->truckingId);
        $trucking->is_closed = 1;
        $trucking->save();

        $truckingItems = $trucking->truckingItems()->paginate();

        $closed = 0;
        $count = 0;
        foreach ($truckingItems as $truckingItem) {
            if ($truckingItem->is_ended == 1) {
                $count = 1;
                $closed += $count;
            }
        }
        
        return view('livewire.trucking.trucking-item.index', compact('trucking', 'truckingItems', 'truckingItem', 'closed'));
    }
}
