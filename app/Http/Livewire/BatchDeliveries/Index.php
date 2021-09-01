<?php

namespace App\Http\Livewire\BatchDeliveries;

use App\Models\BatchDelivery;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    
    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $search;

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($batchDeliveryId)
    {
        session()->flash('status', 'Batch delivery was deleted!');

        BatchDelivery::find($batchDeliveryId)->delete();
    }

    public function confirm($batchDeliveryId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['batchDeliveryId' => $batchDeliveryId]);
    }
    
    public function render()
    {
        $batchDeliveries = BatchDelivery::where('name', 'LIKE', '%' . $this->search . '%')->paginate();

        return view('livewire.batch-deliveries.index', compact('batchDeliveries'));
    }
}
