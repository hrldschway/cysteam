<?php

namespace App\Http\Livewire\Inventories;

use App\Models\Inventory;
use Carbon\Carbon as CarbonCarbon;
use Illuminate\Support\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class ExpiryWatcher extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $selectedFilter = 'Upcoming';

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedFilter',
        'page' => ['except' => 1],
    ];

    public function render()
    {
        $inventories = Inventory::when($this->selectedFilter == 'Upcoming', function ($query) {
            $query->where('expiration_at', '>=', Carbon::today());
        })->when($this->selectedFilter == 'Expired', function ($query) {
            $query->where('expiration_at', '<', Carbon::today());
        })->orderBy('expiration_at')->paginate();
        
        return view('livewire.inventories.expiry-watcher', compact('inventories'));
    }
}
