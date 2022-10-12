<?php

namespace App\Http\Livewire\Trucking;

use App\Models\Trucking;
use App\Models\TruckingItem;
use App\Traits\CustomWithPagination;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class TruckingItems extends Component
{
    use CustomWithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';

    public $pageName = 'truckingItemsPage';

    public $truckingId, $search;

    protected function getListeners()
    {
        return [
            'deleteTruckingItem',
            'refreshTruckingItems'
        ];
    }

    protected function getTrucking()
    {
        return Trucking::find($this->truckingId);
    }

    protected function getTruckingItemsQuery()
    {
        $truckingItems = TruckingItem::where('trucking_id', $this->truckingId);
        if ($this->search) {
            $truckingItems = $truckingItems->whereHas('item', function ($query) {
                $query->where('name', 'LIKE', '%' . $this->search . '%');
            });
        }
        return $truckingItems;
    }

    protected function getPaginatedTruckingItems()
    {
        return $this->getTruckingItemsQuery()
            ->paginate(10, ['*'], 'truckingItemsPage');
    }

    public function updatedSearch()
    {
        $this->resetPage('truckingItemsPage');
    }

    public function confirmDeleteTruckingItem(TruckingItem $truckingItem)
    {
        $this->alert('warning', 'Are you sure?', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Do you want to delete the trucking item?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteTruckingItem',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'data' => ['truckingItem' => $truckingItem->id]
        ]);
    }

    public function deleteTruckingItem($data)
    {
        $truckingItem = TruckingItem::find($data['data']['truckingItem']);
        if ($truckingItem) {
            $truckingItem->sizes()->detach();
            $truckingItem->delete();
            $this->alert('success', 'Successfully Deleted Trucking Item', [
                'position' => 'center',
                'timer' => '3000',
                'toast' => false,
                'text' => 'The trucking item has been deleted.',
            ]);
        } else {
            $this->alert('error', 'Cannot Delete Trucking Item', [
                'position' => 'center',
                'timer' => '3000 ',
                'toast' => false,
                'text' => 'Unable to delete trucking item. The trucking item does not exist or has been already deleted.',
            ]);
        }
    }

    public function refreshTruckingItems()
    {
        $refresh;
    }

    public function mount($truckingId)
    {
        $this->truckingId = $truckingId;
    }

    public function render()
    {
        $trucking = $this->getTrucking();
        $truckingItems = $this->getPaginatedTruckingItems();
        return view('livewire.trucking.trucking-items', compact('trucking', 'truckingItems'));
    }
}
