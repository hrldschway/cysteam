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
    use GeneralInventorable, TruckingItemEndingInventoryTrait;

    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'filterBy',
        'sortBy',
        'page' => ['except' => ''],
    ];

    public $search;

    public $sortBy = 'quantity-desc';

    public $sort;

    public $order;

    public $filterBy;

    public function updateSearch()
    {
        $this->resetPage();
    }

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
        $sortBy = $this->sortBy;

        $arr = explode('-', $sortBy);

        $this->order = $arr[0];

        $this->sort = $arr[1];

        $trucking = Trucking::find($this->truckingId);

        $truckingItems = $trucking->truckingItems()->searchTruckingItems($this->search)
            ->when($this->order == 'quantity', function ($query) {
                $query->orderBy('quantity', $this->sort);
            })->when($this->order == 'item', function ($query) {
                $query->join('items', 'items.id', '=', 'trucking_items.item_id')
                    ->orderBy('items.name', $this->sort);
            })->paginate();

        $endedTruckingItemsCount = $trucking->truckingItems()->where('is_ended', true)->count();

        return view('livewire.trucking.trucking-item.index', compact('trucking', 'truckingItems', 'truckingItem', 'endedTruckingItemsCount'));
    }
}
