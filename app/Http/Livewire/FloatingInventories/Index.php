<?php

namespace App\Http\Livewire\FloatingInventories;

use App\Models\FloatingInventory;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    
    public $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $floatingInventories = FloatingInventory::when($this->search, function ($query) {
                                    $query->whereHas('cart', function ($query) {
                                        $query->where('reference_number', 'LIKE', '%' . $this->search . '%');
                                    })->orWhereHas('cartItem', function ($query) {
                                        $query->whereHas('item', function ($query) {
                                            $query->where('name', 'LIKE', '%' . $this->search . '%');
                                        });
                                    });
                                })->orderByDesc('created_at')->paginate();

        return view('livewire.floating-inventories.index', compact('floatingInventories'));
    }
}
