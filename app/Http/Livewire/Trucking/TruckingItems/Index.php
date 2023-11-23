<?php

namespace App\Http\Livewire\Trucking\TruckingItems;

use App\Models\Trucking;
use App\Models\TruckingItem;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $trucking;
    public $pageName = 'truckingItemsPage';

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteTruckingItem'
        ];
    }

    public function mount($truckingId)
    {
        $this->trucking = Trucking::find($truckingId);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    protected function getTruckingItemsQuery()
    {
        $truckingItems = TruckingItem::where('trucking_id', $this->trucking->id);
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

    public function delete(TruckingItem $truckingItem)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Trucking Item',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteTruckingItem',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['truckingItem' => $truckingItem->id]
        ]);
    }

    public function deleteTruckingItem($data)
    {
        if ($truckingItem = TruckingItem::find(Arr::get($data, 'data.truckingItem'))) {
            $truckingItem->sizes()->detach();
            $truckingItem->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The trucking item has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $truckingItems = $this->getPaginatedTruckingItems();

        return view('livewire.trucking.trucking-items.index', 
            compact('truckingItems'));
    }
}
