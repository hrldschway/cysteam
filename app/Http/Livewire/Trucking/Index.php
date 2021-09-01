<?php

namespace App\Http\Livewire\Trucking;

use App\Models\Trucking;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedStatus' => ['except' => 'all'],
    ];

    public $search;

    public $selectedStatus;

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function confirmDelete($truckingId)
    {
        session()->flash('status', 'Trucking was deleted!');

        Trucking::find($truckingId)->delete();
    }

    public function confirm($truckingId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['truckingId' => $truckingId]);
    }

    public function render(Request $request)
    {
        $truckings = Trucking::searchTruckings($this->search)
                    ->when($this->selectedStatus == 'isClose', function($query){
                        $query->where('is_closed', 1);
                    })
                    ->when($this->selectedStatus == 'isOpen', function($query) {
                        $query->where('is_closed', 0);
                    })->latest()->paginate(15);

        return view('livewire.trucking.index', compact('truckings'));
    }
}
