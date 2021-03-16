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

        if ($truckingItem->actual_quantity > 0) {

            $truckingItem->is_ended = 1;

            $truckingItem->save();

            $quantity = abs($truckingItem->actual_quantity);

            $endingQuantity = abs($truckingItem->ending_inventory);

            $this->generateGeneralInventory($truckingItem, GeneralInventoryType::CREDIT(), $quantity);

            if ($truckingItem->ending_inventory > 0) {
                $this->generateGeneralInventory($truckingItem, GeneralInventoryType::DEBIT(), $endingQuantity);
                $this->return($endingQuantity, $truckingItem->inventories);
            }

            $refresh;
            
        } elseif ($truckingItem->actual_quantity <= 0) {
            $refresh;
        }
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
