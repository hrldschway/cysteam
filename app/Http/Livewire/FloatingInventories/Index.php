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

    public $selectedFilter = 'All';

    public $startDate, $endDate;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
        $this->startDate = request()->start ? request()->start : null;
        $this->endDate = request()->end ? request()->end : null;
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
                                })->when($this->selectedFilter == 'zero-cost', function($query){
                                    $query->whereHas('cartItem', function ($query) {
                                        $query->where('cost', '=', 0);
                                    });
                                })->when($this->startDate && $this->endDate, function($query) {
                                    $query->whereDate('created_at', '>=', $this->startDate)
                                        ->whereDate('created_at', '<=', $this->endDate);
                                })
                                ->orderByDesc('created_at')->paginate();

        return view('livewire.floating-inventories.index', compact('floatingInventories'));
    }
}
