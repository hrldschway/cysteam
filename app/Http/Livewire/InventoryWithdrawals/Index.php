<?php

namespace App\Http\Livewire\InventoryWithdrawals;

use App\Models\InventoryWithdrawal;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $search;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteInventoryWithdrawal'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(InventoryWithdrawal $inventoryWithdrawal)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Inventory Withdrawal',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteInventoryWithdrawal',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['inventoryWithdrawal' => $inventoryWithdrawal->id]
        ]);
    }

    public function deleteInventoryWithdrawal($data)
    {
        if ($inventoryWithdrawal = InventoryWithdrawal::find(Arr::get($data, 'data.inventoryWithdrawal'))) {
            $inventoryWithdrawal->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The inventory withdrawal has been deleted.',
            ]);
        }
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $inventoryWithdrawals = InventoryWithdrawal::when($this->search, function ($query) {
            $query->whereHas('employee', function ($query) {
                $query->searchEmployees($this->search);
            })->orWhereHas('supplier', function ($query) {
                $query->searchSuppliers($this->search);
            })->orWhereHas('customer', function ($query) {
                $query->searchCustomers($this->search);
            });
        })->latest()->paginate();

        return view('livewire.inventory-withdrawals.index', compact('inventoryWithdrawals'));
    }
}
