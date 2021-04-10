<?php

namespace App\Http\Livewire\Trucking;

use App\Models\Trucking;
use Livewire\Component;
use Livewire\WithPagination;

class Show extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $truckingId;

    public function generateEndingInventory($truckingId)
    {
        session()->flash('status', 'Generating ending inventory enabled!');

        $trucking = Trucking::find($truckingId);
        $trucking->is_closed = 1;
        $trucking->save();

        return redirect()->route('truckings.endingInventory', $trucking->id);
    }

    public function confirm($truckingId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['truckingId' => $truckingId]);
    }

    public function mount($truckingId)
    {
        $this->truckingId = $truckingId;
    }

    public function render()
    {
        $trucking = Trucking::find($this->truckingId);
        
        $agents = $trucking->users()->paginate(15, ['*'], 'agents_page');

        $truckingItems = $trucking->truckingItems()->paginate(15, ['*'], 'trucking_items_page');

        $carts = $trucking->carts()->paginate(15, ['*'], 'trucking_carts_page');

        $batchDeliveries = $trucking->batchDeliveries()->paginate(15, ['*'], 'batch_deliveries_page');

        return view('livewire.trucking.show', compact('trucking', 'agents', 'truckingItems', 'carts','batchDeliveries'));
    }
}
