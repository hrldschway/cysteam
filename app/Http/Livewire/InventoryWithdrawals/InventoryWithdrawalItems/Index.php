<?php

namespace App\Http\Livewire\InventoryWithdrawals\InventoryWithdrawalItems;

use App\Models\InventoryWithdrawal;
use App\Models\InventoryWithdrawalItem;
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
    public $inventoryWithdrawalId;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteInventoryWithdrawalItem'
        ];
    }

    public function mount($inventoryWithdrawalId)
    {
        $this->inventoryWithdrawalId = $inventoryWithdrawalId;
    }

    public function delete(InventoryWithdrawalItem $inventoryWithdrawalItem)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Inventory Withdrawal Item',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteInventoryWithdrawalItem',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['inventoryWithdrawalItem' => $inventoryWithdrawalItem->id]
        ]);
    }

    public function deleteInventoryWithdrawalItem($data)
    {
        if ($inventoryWithdrawalItem = InventoryWithdrawalItem::find(Arr::get($data, 'data.inventoryWithdrawalItem'))) {
            $inventoryWithdrawalItem->sizes()->detach();
            $inventoryWithdrawalItem->delete();

            $inventoryWithdrawal = $inventoryWithdrawalItem->inventoryWithdrawal;
            $inventoryWithdrawal->total_amount = $inventoryWithdrawal->inventoryWithdrawalItems->sum('amount');
            $inventoryWithdrawal->total_sales = $inventoryWithdrawal->inventoryWithdrawalItems->sum('sales');
            $inventoryWithdrawal->save();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The inventory withdrawal item has been deleted.',
            ]);
        }
    }

    public function render()
    { 
        $inventoryWithdrawal = InventoryWithdrawal::find($this->inventoryWithdrawalId);

        $inventoryWithdrawalItems = $inventoryWithdrawal->inventoryWithdrawalItems()
            ->when($this->search, function ($query) {
                $query->whereHas('item', function ($query) {
                    $query->searchItems($this->search);
                });
            })->paginate();

        return view('livewire.inventory-withdrawals.inventory-withdrawal-items.index', 
            compact(
                'inventoryWithdrawal',
                'inventoryWithdrawalItems'
            )
        );
    }
}
