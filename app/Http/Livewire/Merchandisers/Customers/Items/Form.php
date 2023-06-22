<?php

namespace App\Http\Livewire\Merchandisers\Customers\Items;

use App\Models\Merchandiser;
use App\Models\MerchandiserCustomer;
use App\Models\MerchandiserCustomerItem;
use App\Models\MerchandiserItem;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $customer_id;
    public $merchandiserCustomer;
    public $merchandiserCustomerItem;

    protected function rules()
    {
        return [
            'merchandiserCustomerItem.customer_price' => ['bail', 'nullable', 'numeric'],
            'merchandiserCustomerItem.stocks' => ['bail', 'nullable', 'numeric'],
            'merchandiserCustomerItem.inventory_level' => ['bail', 'nullable', 'numeric'],
            'merchandiserCustomerItem.received_stocks_at' => ['bail', 'nullable', 'date'],
        ];
    }

    public function mount($merchandiserCustomerId, $merchandiserCustomerItemId)
    {
        $this->merchandiserCustomer = MerchandiserCustomer::find($merchandiserCustomerId);
        $this->merchandiserCustomerItem = MerchandiserCustomerItem::find($merchandiserCustomerItemId);
    }

    public function update()
    {
        $this->validate();

        $this->merchandiserCustomerItem->merchandiser_customer_id = $this->merchandiserCustomer->id;
        $this->merchandiserCustomerItem->item_id = $this->merchandiserCustomerItem->item_id;
        $this->merchandiserCustomerItem->customer_price = $this->merchandiserCustomerItem->customer_price;
        $this->merchandiserCustomerItem->stocks = $this->merchandiserCustomerItem->stocks;
        $this->merchandiserCustomerItem->inventory_level = $this->merchandiserCustomerItem->inventory_level;
        $this->merchandiserCustomerItem->received_stocks_at = isset($this->merchandiserCustomerItem->received_stocks_at) ? 
        Carbon::parse($this->merchandiserCustomerItem->received_stocks_at)->format('Y-m-d') : null;
        $this->merchandiserCustomerItem->save();
        
        $this->closeModal();
        $this->emitTo('merchandisers.customers.items.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The merchandiser customer was successfully updated.',
        ]);
    }

    public function render()
    {
        return view('livewire.merchandisers.customers.items.form');
    }
}
