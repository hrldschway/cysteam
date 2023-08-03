<?php

namespace App\Http\Livewire\Merchandisers\Customers\Items\Inventories;

use App\Models\MerchandiserCustomerInventory;
use App\Models\MerchandiserCustomerItem;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $isShortcut;
    public $merchandiserCustomerItem;
    public $merchandiserCustomerInventory;

    public function rules()
    {
        return [
            'merchandiserCustomerInventory.stocks' => ['bail', 'required', 'numeric', 'gt:0'],
            'merchandiserCustomerInventory.inventory_at' => ['bail', 'required', 'date'],
            'merchandiserCustomerInventory.remarks' => ['bail', 'nullable'],
            'merchandiserCustomerInventory.is_new_stocks' => ['bail', 'boolean'],
        ];
    }

    public function mount($merchandiserCustomerItemId, $merchandiserCustomerInventoryId = null, $isShortcut = false)
    {
        $this->merchandiserCustomerItem = MerchandiserCustomerItem::find($merchandiserCustomerItemId);
        $this->merchandiserCustomerInventory = MerchandiserCustomerInventory::findOrNew($merchandiserCustomerInventoryId);
        $this->merchandiserCustomerInventory->is_new_stocks = false;
        $this->isShortcut = $isShortcut;
    }

    public function create()
    {
        $this->validate();

        $this->merchandiserCustomerInventory->merchandiser_customer_item_id = $this->merchandiserCustomerItem->id;
        $this->merchandiserCustomerInventory->stocks = $this->merchandiserCustomerInventory->stocks;
        $this->merchandiserCustomerInventory->inventory_at = Carbon::parse($this->merchandiserCustomerInventory->inventory_at)->format('Y-m-d H:i:s');
        $this->merchandiserCustomerInventory->remarks = $this->merchandiserCustomerInventory->remarks;
        $this->merchandiserCustomerInventory->is_new_stocks = $this->merchandiserCustomerInventory->is_new_stocks;
        $this->merchandiserCustomerInventory->save();

        if ($this->merchandiserCustomerInventory->is_new_stocks) {
            $merchandiserCustomerItem = $this->merchandiserCustomerInventory->merchandiserCustomerItem;
            $merchandiserCustomerItem->stocks += $this->merchandiserCustomerInventory->stocks;
            $merchandiserCustomerItem->received_stocks_at = Carbon::parse($this->merchandiserCustomerInventory->inventory_at)->format('Y-m-d');
            $merchandiserCustomerItem->save();
        } else {
            $merchandiserCustomerItem = $this->merchandiserCustomerInventory->merchandiserCustomerItem;
            $merchandiserCustomerItem->stocks = $this->merchandiserCustomerInventory->stocks;
            $merchandiserCustomerItem->received_stocks_at = Carbon::parse($this->merchandiserCustomerInventory->inventory_at)->format('Y-m-d');
            $merchandiserCustomerItem->save();
        }

        $this->closeModal();

        $component = $this->isShortcut ? 
        'merchandisers.customers.items.index' : 
        'merchandisers.customers.items.inventories.index';

        $this->emitTo($component, 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The merchandiser customer inventory was successfully created.',
        ]);
    }

    public function render()
    {
        return view('livewire.merchandisers.customers.items.inventories.form');
    }
}
