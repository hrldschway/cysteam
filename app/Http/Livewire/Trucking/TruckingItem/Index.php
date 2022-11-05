<?php

namespace App\Http\Livewire\Trucking\TruckingItem;

use App\Models\Trucking;
use App\Models\TruckingItem;
use App\Traits\GeneralInventorable;
use App\Traits\TruckingItemEndingInventoryTrait;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    use GeneralInventorable, TruckingItemEndingInventoryTrait;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'filterBy',
        'sortBy',
    ];

    public $truckingId;

    public $search, $sortBy, $sort, $order;

    public $filterBy;


    protected function getEndedTruckingItemCount(): int
    {
        return TruckingItem::selectRaw('COUNT(1) as total_ended_count')
            ->where('trucking_id', $this->truckingId)
            ->where('is_ended', true)->pluck('total_ended_count')->first();
    }

    protected function getTruckingItems()
    {
        $truckingItems = TruckingItem::select('trucking_items.id as id', 'trucking_items.item_id as item_id')
            ->where('trucking_id', $this->truckingId);
        if ($this->search) {
            $truckingItems = $truckingItems->searchTruckingItems($this->search);
        }
        $truckingItems = $truckingItems->orderBy('is_ended');
        switch ($this->order) {
            case 'quantity':
                $truckingItems = $truckingItems->orderBy('quantity', $this->sort);
                break;
            case 'item':
                $truckingItems = $truckingItems->join('items', 'items.id', '=', 'trucking_items.item_id')
                    ->orderBy('items.name', $this->sort);
                break;
            case 'finished':
                $truckingItems = $truckingItems->orderBy('is_ended', $this->sort)
                    ->orderBy('quantity', 'desc');
                break;
        }
        return $truckingItems->paginate();
    }

    protected function updatedSortBy($value)
    {
        $arr = explode('-', $value);
        $this->order = $arr[0];
        $this->sort = $arr[1];
    }

    public function mount($truckingId)
    {
        $this->truckingId = $truckingId;
        $this->sortBy = 'quantity-desc';
    }

    public function render()
    {
        $trucking = Trucking::find($this->truckingId);
        $truckingItems = $this->getTruckingItems();
        $endedTruckingItemsCount = $this->getEndedTruckingItemCount();
        return view('livewire.trucking.trucking-item.index', compact('trucking', 'truckingItems', 'endedTruckingItemsCount'));
    }
}
