<?php

namespace App\Http\Livewire\Customer;

use App\Models\Cart;
use App\Models\Customer;
use Livewire\Component;
use Livewire\WithPagination;

class Transaction extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $customerId;

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function mount($customerId)
    {
        $this->customerId = $customerId;
    }

    public function render()
    {
        $customer = Customer::find($this->customerId);

        $carts = Cart::where('customer_id', $customer->id)
            ->searchCarts($this->search)->latest()->paginate();

        return view('livewire.customer.transaction', compact('customer', 'carts'));
    }
}
