<?php

namespace App\Http\Livewire\Customer;

use App\Enums\CartState;
use App\Models\Cart;
use App\Models\Customer;
use Livewire\Component;
use Livewire\WithPagination;

class Transaction extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;
    public $customer;

    protected function getListeners()
    {
        return  [
            'searchUpdated' => 'updateSearch'
        ];
    }

    public function updateSearch($search)
    {
        $this->search = $search;
    }

    public function mount($customerId, $search)
    {
        $this->customer = Customer::find($customerId);
        $this->search = $search;
    }

    public function render()
    {
        $transactions = Cart::where('customer_id', $this->customer->id)->where('state', CartState::COMPLETED)
            ->searchCarts($this->search)->latest()->paginate();

        return view('livewire.customer.transaction', compact('transactions'));
    }
}
