<?php

namespace App\Http\Livewire\Supplier;

use App\Enums\Principal;
use App\Models\Supplier;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireAlert, WithPagination;

    public $selectedStatus = Principal::PRINCIPAL;
    
    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $search;

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteSupplier'
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function delete(Supplier $supplier)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Supplier',
            'text' => 'Please be sure that there are no important transaction/s remaining!',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteSupplier',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['supplier' => $supplier->id]
        ]);
    }

    public function deleteSupplier($data)
    {
        if ($supplier = Supplier::find(Arr::get($data, 'data.supplier'))) {

            $supplier->delete();
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The supplier has been deleted.',
            ]);
        }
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
