<?php

namespace App\Http\Livewire\Trucking;

use App\Enums\CostingMethod;
use App\Enums\GeneralInventoryType;
use App\Models\Item;
use App\Models\Trucking;
use Livewire\Component;
use Livewire\WithPagination;
use App\Traits\GeneralInventorable;

class Show extends Component
{
    use WithPagination, GeneralInventorable;

    protected $paginationTheme = 'bootstrap';

    public $truckingId;

    public $search;

    public $isTruckingItemFinalized = false;

    public $truckingItemErrorMessages = [];

    public $statusMessage = '';

    public $closed = 0;

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function generateEndingInventory($truckingId)
    {
        session()->flash('status', 'Generating ending inventory enabled!');

        $trucking = Trucking::find($truckingId);
        $trucking->generated_ending = 1;
        $trucking->save();

        return redirect()->route('truckings.endingInventory', $trucking->id);
    }

    public function confirm($truckingId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['truckingId' => $truckingId]);
    }

    public function finalizeTruckingItems()
    {
        $trucking = Trucking::findOrFail($this->truckingId);

        foreach($trucking->truckingItems as $truckingItem) {
            $item = Item::findOrFail($truckingItem->item_id);

            $itemTotalQuantity = $item->inventories->sum('quantity');

            if($truckingItem->quantity > $itemTotalQuantity) {
                $this->truckingItemErrorMessages[] = 'Insufficient inventory quantity for item: ' . $item->name;
            }

            if(empty($this->truckingItemErrorMessages)) {
                if ($truckingItem->item->costing_method == CostingMethod::FIFO) {
                    $inventories = $truckingItem->item->inventories->sortBy('purchase_date');
                } else {
                    $inventories = $truckingItem->item->inventories->sortByDesc('purchase_date');
                }
    
                $quantity = $truckingItem->quantity;
    
                foreach ($inventories as $inventory) {
                    if ($inventory->quantity >= $quantity) {
                        $pivotQty = $quantity;
                        $removeQuantity = $inventory->quantity - $quantity;
                        $quantity = 0;
                    } else {
                        $pivotQty = $inventory->quantity;
                        $removeQuantity = 0;
                        $quantity = $quantity - $inventory->quantity;
                    }
    
                    if ($pivotQty > 0) {
                        $truckingItem->inventories()->attach($inventory, ["quantity" => $pivotQty]);
                    }
                    
                    $inventory->quantity = $removeQuantity;
                    $inventory->save();
    
                    if ($quantity === 0) {
                        continue;
                    }
                }

                
                $this->generateGeneralInventory($truckingItem, GeneralInventoryType::getValue('CREDIT'));
                
                $trucking->is_closed = 1;
                $trucking->save();

                $this->statusMessage = 'The trucking items has been finalized.';
            }
        }
        
    }

    public function mount($truckingId)
    {
        $this->truckingId = $truckingId;
    }

    public function render()
    {
        $trucking = Trucking::find($this->truckingId);
        
        if($trucking->truckingItems->isNotEmpty()) {
            $count = 0;
            foreach ($trucking->truckingItems as $truckingItem) {
                if ($truckingItem->is_ended == 1) {
                    $count = 1;
                    $this->closed += $count;
                }
            }
        }
        
        $agents = $trucking->users()->paginate(15, ['*'], 'agents_page');

        $truckingItems = $trucking->truckingItems($this->search)->paginate(15, ['*'], 'trucking_items_page');

        $carts = $trucking->carts()->paginate(15, ['*'], 'trucking_carts_page');

        $batchDeliveries = $trucking->batchDeliveries()->paginate(15, ['*'], 'batch_deliveries_page');

        return view('livewire.trucking.show', compact('trucking', 'agents', 'truckingItems', 'carts', 'batchDeliveries'));
    }
}
