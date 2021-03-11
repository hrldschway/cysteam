<?php

namespace App\Http\Livewire\Trucking\TruckingItem;

use App\Models\Trucking;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $truckingId;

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
