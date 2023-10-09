<?php

namespace App\Http\Livewire\InventoryWithdrawalGroups;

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

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteInventoryWithdrawalGroup'
        ];
    }

    public function delete(InventoryWithdrawalGroup $inventoryWithdrawalGroup)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Inventory Withdrawal Group',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteInventoryWithdrawalGroup',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['inventoryWithdrawalGroup' => $inventoryWithdrawalGroup->id]
        ]);
    }

    public function deleteInventoryWithdrawalGroup($data)
    {
        if ($inventoryWithdrawalGroup = InventoryWithdrawalGroup::find(Arr::get($data, 'data.inventoryWithdrawalGroup'))) {
            $inventoryWithdrawalGroup->delete();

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
        $inventoryWithdrawalGroups = InventoryWithdrawalGroup::searchInventoryWithdrawalGroups($this->search)
            ->orderByDesc('id')->paginate(15);

        return view('livewire.inventory-withdrawal-groups.index', 
            compact('inventoryWithdrawalGroups'));
    }
}
