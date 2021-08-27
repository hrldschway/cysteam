<?php

namespace App\Http\Livewire\Trucking\TruckingItem;

use App\Enums\GeneralInventoryType;
use App\Models\Trucking;
use App\Models\TruckingItem;
use Livewire\Component;
use App\Traits\GeneralInventorable;
use App\Traits\TruckingItemEndingInventoryTrait;

class Index extends Component
{
    use GeneralInventorable, TruckingItemEndingInventoryTrait;

    protected $queryString = [
        'search' => ['except' => ''],
        'filterBy',
        'sortBy',
    ];

    public $search;

    public $sortBy = 'quantity-desc';

    public $sort;

    public $order;

    public $filterBy;

    public $truckingId;

    public function updatedSortBy($value)
    {
        $this->sortBy = $value;

        return redirect('truckings/' . $this->truckingId . '/trucking-items/ending-inventory?sortBy=' . $this->sortBy);
    }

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

    public function mount($truckingId, $sortBy = null , $search = null)
    {
        $this->truckingId = $truckingId;

        if ($sortBy != null) {
          $this->sortBy = $sortBy;
        }

        if ($search != null) {
          $this->search = $search;
        }
    }

    public function render(TruckingItem $truckingItem)
    {
        $sortBy = $this->sortBy;

        $arr = explode('-', $sortBy);

        $this->order = $arr[0];

        $this->sort = $arr[1];

        $trucking = Trucking::find($this->truckingId);

        $truckingItems = $trucking->truckingItems()
            ->when($this->search, function ($query) {
                $query->searchTruckingItems($this->search);
            })->when($this->order == 'quantity', function ($query) {
                $query->orderBy('quantity', $this->sort);
            })->when($this->order == 'item', function ($query) {
                $query->join('items', 'items.id', '=', 'trucking_items.item_id')
                    ->orderBy('items.name', $this->sort);
            })->when($this->order == 'finished', function ($query) {
                $query->orderBy('is_ended', $this->sort)
                    ->orderBy('quantity', 'desc');
            })->paginate();

        $truckingItems->appends(['sortBy' => $this->sortBy, 'search' => $this->search]);

        $endedTruckingItemsCount = $trucking->truckingItems()->where('is_ended', true)->count();

        return view('livewire.trucking.trucking-item.index', compact('trucking', 'truckingItems', 'truckingItem', 'endedTruckingItemsCount'));
    }
}
