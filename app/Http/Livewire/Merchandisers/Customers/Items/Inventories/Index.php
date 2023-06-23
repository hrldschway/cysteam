<?php

namespace App\Http\Livewire\Merchandisers\Customers\Items\Inventories;

use App\Models\MerchandiserCustomerInventory;
use App\Models\MerchandiserCustomerItem;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';

    public $merchandiserCustomerItem;

    public function mount($merchandiserCustomerItemId)
    {
        $this->merchandiserCustomerItem = MerchandiserCustomerItem::find($merchandiserCustomerItemId);
    }

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteMerchandiserCustomerInventory'
        ];
    }

    public function delete(MerchandiserCustomerInventory $merchandiserCustomerInventory)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Inventory',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteMerchandiserCustomerInventory',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['merchandiserCustomerInventory' => $merchandiserCustomerInventory->id]
        ]);
    }

    public function deleteMerchandiserCustomerInventory($data)
    {
        if ($merchandiserCustomerInventory = MerchandiserCustomerInventory::find(Arr::get($data, 'data.merchandiserCustomerInventory'))) {
            $merchandiserCustomerInventory->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The merchandiser customer inventory has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $merchandiserCustomerInventories = $this->merchandiserCustomerItem
            ->merchandiserCustomerInventories()->orderByDesc('id')->paginate();

        return view('livewire.merchandisers.customers.items.inventories.index', 
            compact('merchandiserCustomerInventories'));
    }
}
