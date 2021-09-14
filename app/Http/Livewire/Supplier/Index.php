<?php

namespace App\Http\Livewire\Supplier;

use App\Enums\Principal;
use App\Models\Supplier;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $selectedStatus = Principal::PRINCIPAL;
    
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

    public function confirm($supplierId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['supplierId' => $supplierId]);
    }

    public function deleteSupplier(Supplier $supplier)
    {
        $supplier->delete();

        session()->flash('status', 'The supplier was deleted.');

        return redirect()->route('suppliers.index');
    }

    public function render()
    {
        $suppliers = Supplier::searchSuppliers($this->search)
            ->when($this->selectedStatus == Principal::PRINCIPAL, function($query){
                $query->where('is_principal', true);
            })->orderByDesc('created_at')->paginate();

        return view('livewire.supplier.index', compact('suppliers'));
    }
}
