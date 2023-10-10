<?php

namespace App\Http\Livewire\InventoryWithdrawalGroups\InventoryWithdrawals;

use App\Models\InventoryWithdrawal;
use App\Models\InventoryWithdrawalGroup;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $inventoryWithdrawalGroup;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'detachInventoryWithdrawal'
        ];
    }

    public function mount($inventoryWithdrawalGroupId)
    {
        $this->inventoryWithdrawalGroup = InventoryWithdrawalGroup::find($inventoryWithdrawalGroupId);
    }

    public function detach(InventoryWithdrawal $inventoryWithdrawal)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Inventory Withdrawal',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'detachInventoryWithdrawal',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['inventoryWithdrawal' => $inventoryWithdrawal->id]
        ]);
    }

    public function detachInventoryWithdrawal($data)
    {
        if ($inventoryWithdrawal = InventoryWithdrawal::find(Arr::get($data, 'data.inventoryWithdrawal'))) {
            $this->inventoryWithdrawalGroup->inventoryWithdrawals()->detach($inventoryWithdrawal->id);

            $this->inventoryWithdrawalGroup->total_amount = $this->inventoryWithdrawalGroup->inventoryWithdrawals->sum('total_amount');
            $this->inventoryWithdrawalGroup->total_sales = $this->inventoryWithdrawalGroup->inventoryWithdrawals->sum('total_sales');
            $this->inventoryWithdrawalGroup->save();

            $this->emitTo('inventory-withdrawal-groups.details', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The inventory withdrawal group has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $inventoryWithdrawals = $this->inventoryWithdrawalGroup
            ->inventoryWithdrawals()->paginate();

        return view('livewire.inventory-withdrawal-groups.inventory-withdrawals.index', 
            compact('inventoryWithdrawals'));
    }
}
