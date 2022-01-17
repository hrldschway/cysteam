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
        $inventories = Inventory::searchItems($this->search)
        ->when($this->selectedFilter == 'Upcoming', function ($query) {
            $query->where('expiration_at', '>=', Carbon::today());
            $query->where('quantity', '>=', 1);
        })->when($this->selectedFilter == 'Expired', function ($query) {
            $query->where('expiration_at', '<', Carbon::today());
            $query->where('quantity', '>=', 1);
        })->when($this->selectedFilter == 'NoDate', function ($query) {
            $query->whereNull('expiration_at');
            $query->where('quantity', '>=', 1);
        })->orderBy('expiration_at')->paginate();
        
        return view('livewire.inventories.expiry-watcher', compact('inventories'));
    }
}
