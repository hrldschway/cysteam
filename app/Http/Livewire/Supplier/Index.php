<?php

namespace App\Http\Livewire\Supplier;

use App\Models\Supplier;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $selectedStatus;
    
    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $search;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $suppliers = Supplier::searchSuppliers($this->search)->where('is_principal', 1)
            ->when($this->selectedStatus == 'Principal', function($query){
                $query->where('is_principal', 1);
            })->orderByDesc('created_at')->paginate();

        return view('livewire.supplier.index', compact('suppliers'));
    }
}
